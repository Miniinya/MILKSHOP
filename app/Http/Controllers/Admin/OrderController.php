<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\LoyaltyPointService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private LoyaltyPointService $loyaltyPointService)
    {
    }

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('user')
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $query->where(function ($subQuery) use ($request) {
                    $subQuery->where('order_code', 'like', '%' . $request->keyword . '%')
                        ->orWhere('customer_name', 'like', '%' . $request->keyword . '%')
                        ->orWhere('customer_phone', 'like', '%' . $request->keyword . '%');
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled,failed'],
        ]);

        $oldStatus = $order->status;
        $order->update([
            'status' => $data['status'],
        ]);

        if (in_array($data['status'], ['cancelled', 'failed'], true)) {
            $this->loyaltyPointService->refundRedeemForOrder($order->fresh());
        }

        if ($data['status'] === 'completed' && $oldStatus !== 'completed') {
            if ($order->payment_method === 'cod' && $order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);
            }

            if ($order->fresh()->payment_status === 'paid') {
                $this->loyaltyPointService->earnForOrder($order->fresh());
            }
        }

        return back()->with('success', 'Da cap nhat trang thai don hang.');
    }
}
