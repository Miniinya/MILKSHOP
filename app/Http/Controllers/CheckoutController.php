<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\LoyaltyPointService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private LoyaltyPointService $loyaltyPointService
    )
    {
        $this->middleware('auth');
    }

    public function index(): View|RedirectResponse
    {
        $items = $this->cartService->items();

        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Gio hang dang trong.');
        }

        $subtotal = $this->cartService->subtotal();
        $shippingFee = 0;
        $availablePoints = (int) auth()->user()->loyalty_points;
        $requestedPoints = max(0, (int) old('points_to_use', 0));
        $redeem = $this->loyaltyPointService->resolveRedeem($requestedPoints, $availablePoints, $subtotal);
        $total = max(0, $subtotal + $shippingFee - $redeem['discount']);

        return view('shop.checkout', [
            'cartItems' => $items,
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'availablePoints' => $availablePoints,
            'pointValueVnd' => LoyaltyPointService::REDEEM_VALUE_VND,
            'maxRedeemPercent' => LoyaltyPointService::MAX_REDEEM_PERCENT,
            'pointsToUse' => $redeem['points_used'],
            'pointsDiscount' => $redeem['discount'],
            'estimatedEarnPoints' => $this->loyaltyPointService->calculateEarnPoints($total),
            'total' => $total,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cod,vnpay'],
            'points_to_use' => ['nullable', 'integer', 'min:0'],
        ]);

        $cartItems = $this->cartService->items();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Gio hang dang trong.');
        }

        $subtotal = $this->cartService->subtotal();
        $shippingFee = 0;
        $availablePoints = (int) auth()->user()->fresh()->loyalty_points;
        $requestedPoints = max(0, (int) ($data['points_to_use'] ?? 0));
        $redeem = $this->loyaltyPointService->resolveRedeem($requestedPoints, $availablePoints, $subtotal);
        $pointsUsed = $redeem['points_used'];
        $pointsDiscount = $redeem['discount'];
        $total = max(0, $subtotal + $shippingFee - $pointsDiscount);
        $pointsEarned = $this->loyaltyPointService->calculateEarnPoints($total);

        try {
            /** @var Order $order */
            $order = DB::transaction(function () use ($data, $cartItems, $subtotal, $shippingFee, $total, $pointsUsed, $pointsDiscount, $pointsEarned) {
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_code' => $this->generateOrderCode(),
                    'status' => 'pending',
                    'payment_method' => $data['payment_method'],
                    'payment_status' => 'unpaid',
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'points_used' => $pointsUsed,
                    'points_discount' => $pointsDiscount,
                    'points_earned' => $pointsEarned,
                    'total' => $total,
                    'customer_name' => $data['customer_name'],
                    'customer_phone' => $data['customer_phone'],
                    'customer_email' => $data['customer_email'],
                    'customer_address' => $data['customer_address'],
                    'note' => $data['note'] ?? null,
                ]);

                foreach ($cartItems as $item) {
                    $product = $item['product']->fresh();

                    if (!$product || $product->stock < $item['quantity']) {
                        throw new \RuntimeException('San pham ' . ($item['product']->name ?? '') . ' khong du ton kho.');
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $item['unit_price'],
                        'quantity' => $item['quantity'],
                        'line_total' => $item['line_total'],
                    ]);
                }

                if ($pointsUsed > 0) {
                    $this->loyaltyPointService->redeemForOrder($order);
                }

                return $order;
            });
        } catch (\RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        if ($order->payment_method === 'cod') {
            DB::transaction(function () use ($order) {
                foreach ($order->items()->with('product')->get() as $item) {
                    if ($item->product && $item->product->stock >= $item->quantity) {
                        $item->product->decrement('stock', $item->quantity);
                    }
                }

                $order->update(['status' => 'processing']);
            });

            $this->cartService->clear();
            return redirect()->route('orders.show', $order)->with('success', 'Dat hang thanh cong. Don hang COD da duoc tao.');
        }

        return redirect()->route('payment.vnpay.redirect', $order);
    }

    private function generateOrderCode(): string
    {
        return 'SMK' . now()->format('YmdHis') . random_int(100, 999);
    }
}
