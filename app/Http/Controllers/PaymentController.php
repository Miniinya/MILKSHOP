<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\CartService;
use App\Services\LoyaltyPointService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private LoyaltyPointService $loyaltyPointService
    )
    {
        $this->middleware('auth')->except('vnpayReturn');
    }

    public function redirectToVnpay(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless($order->payment_method === 'vnpay', 404);
        abort_unless($order->payment_status === 'unpaid', 404);

        $tmnCode = config('services.vnpay.tmn_code');
        $hashSecret = config('services.vnpay.hash_secret');
        $baseUrl = config('services.vnpay.url', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');

        if (!$tmnCode || !$hashSecret) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'VNPAY chua duoc cau hinh TMN_CODE/HASH_SECRET.');
        }

        if (blank($order->vnp_txn_ref)) {
            $order->update([
                'vnp_txn_ref' => 'SMK' . $order->id . now()->format('His'),
            ]);
        }

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_Command' => 'pay',
            'vnp_TmnCode' => $tmnCode,
            'vnp_Amount' => $order->total * 100,
            'vnp_CurrCode' => 'VND',
            'vnp_TxnRef' => $order->vnp_txn_ref,
            'vnp_OrderInfo' => 'Thanh toan don hang ' . $order->order_code,
            'vnp_OrderType' => 'other',
            'vnp_Locale' => 'vn',
            'vnp_ReturnUrl' => $this->resolveReturnUrl(),
            'vnp_IpAddr' => filter_var(request()->ip(), FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
                ? request()->ip()
                : '127.0.0.1',
            'vnp_CreateDate' => now()->format('YmdHis'),
        ];

        $hashData = $this->buildVnpayHashData($inputData);
        $secureHash = hash_hmac('sha512', $hashData, $hashSecret);
        $queryString = $this->buildVnpayHashData($inputData)
            . '&vnp_SecureHash=' . $secureHash;
        $paymentUrl = $baseUrl . '?' . $queryString;

        $this->logPaymentEvent($order, $inputData, 'initiated', 'Khoi tao giao dich VNPAY.');

        return redirect()->away($paymentUrl);
    }

    public function vnpayReturn(Request $request): RedirectResponse
    {
        $vnpData = $request->all();
        $vnpSecureHash = $vnpData['vnp_SecureHash'] ?? '';
        unset($vnpData['vnp_SecureHash'], $vnpData['vnp_SecureHashType']);

        $hashData = $this->buildVnpayHashData($vnpData);
        $generatedHash = hash_hmac('sha512', $hashData, (string) config('services.vnpay.hash_secret'));

        $txnRef = $request->input('vnp_TxnRef');
        $order = Order::where('vnp_txn_ref', $txnRef)->first();

        if (!$order) {
            $this->logPaymentEvent(null, $request->all(), 'failed', 'Khong tim thay don hang cho txn_ref=' . $txnRef);
            $feUrl = (string) config('services.vnpay.fe_url');
            if ($feUrl !== '') {
                return redirect()->away(rtrim($feUrl, '/') . '/payment-result?status=failed&message=Khong_tim_thay_don_hang');
            }

            return redirect()->route('shop.index')->with('error', 'Khong tim thay don hang VNPAY.');
        }

        $isValidSignature = hash_equals(strtolower($generatedHash), strtolower($vnpSecureHash));
        $isSuccessCode = $request->input('vnp_ResponseCode') === '00'
            && $request->input('vnp_TransactionStatus') === '00';

        if (!$isValidSignature || !$isSuccessCode) {
            $order->update([
                'status' => 'failed',
                'payment_status' => 'failed',
            ]);
            $this->loyaltyPointService->refundRedeemForOrder($order);
            $this->logPaymentEvent($order, $request->all(), 'failed', 'Sai chu ky hoac response code that bai.');

            return $this->buildPaymentResultRedirect(
                $order,
                false,
                'Thanh toan VNPAY that bai hoac du lieu khong hop le.'
            );
        }

        try {
            DB::transaction(function () use ($order, $request) {
                $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($lockedOrder->payment_status === 'paid') {
                    return;
                }

                foreach ($lockedOrder->items()->with('product')->get() as $item) {
                    if ($item->product && $item->product->stock < $item->quantity) {
                        throw new \RuntimeException('Khong du ton kho de xac nhan don.');
                    }
                }

                foreach ($lockedOrder->items()->with('product')->get() as $item) {
                    if ($item->product) {
                        $item->product->decrement('stock', $item->quantity);
                    }
                }

                $lockedOrder->update([
                    'status' => 'processing',
                    'payment_status' => 'paid',
                    'vnp_transaction_no' => $request->input('vnp_TransactionNo'),
                    'paid_at' => now(),
                ]);
            });
        } catch (\RuntimeException $exception) {
            $order->update([
                'status' => 'failed',
                'payment_status' => 'failed',
            ]);
            $this->loyaltyPointService->refundRedeemForOrder($order);
            $this->logPaymentEvent($order, $request->all(), 'failed', $exception->getMessage());

            return $this->buildPaymentResultRedirect($order, false, $exception->getMessage());
        }

        $this->logPaymentEvent($order, $request->all(), 'success', 'Thanh toan VNPAY thanh cong.');
        $this->loyaltyPointService->earnForOrder($order->fresh());

        if (auth()->check() && auth()->id() === $order->user_id) {
            $this->cartService->clear();
        }

        return $this->buildPaymentResultRedirect($order, true, 'Don hang da thanh toan thanh cong.');
    }

    private function resolveReturnUrl(): string
    {
        $configuredUrl = (string) config('services.vnpay.return_url');

        // Local dev often changes port (8000/8080). Prefer current app URL in local mode.
        if ($configuredUrl !== '' && !app()->environment('local')) {
            return $configuredUrl;
        }

        return route('payment.vnpay.return.api');
    }

    private function buildPaymentResultRedirect(Order $order, bool $isSuccess, string $message): RedirectResponse
    {
        $feUrl = (string) config('services.vnpay.fe_url');

        if ($feUrl !== '') {
            $query = http_build_query([
                'status' => $isSuccess ? 'success' : 'failed',
                'order_id' => $order->id,
                'order_code' => $order->order_code,
                'message' => $message,
            ]);

            return redirect()->away(rtrim($feUrl, '/') . '/payment-result?' . $query);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with($isSuccess ? 'success' : 'error', $message);
    }

    private function buildVnpayHashData(array $data): string
    {
        ksort($data);

        $segments = [];
        foreach ($data as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $segments[] = urlencode((string) $key) . '=' . urlencode((string) $value);
        }

        return implode('&', $segments);
    }

    private function logPaymentEvent(?Order $order, array $payload, string $status, string $message): void
    {
        PaymentTransaction::create([
            'order_id' => $order?->id,
            'provider' => 'vnpay',
            'txn_ref' => $payload['vnp_TxnRef'] ?? $order?->vnp_txn_ref,
            'transaction_no' => $payload['vnp_TransactionNo'] ?? null,
            'response_code' => $payload['vnp_ResponseCode'] ?? null,
            'status' => $status,
            'message' => $message,
            'payload' => $payload,
        ]);
    }
}
