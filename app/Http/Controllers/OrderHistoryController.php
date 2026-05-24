<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $user = auth()->user()->fresh();

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('shop.orders.index', [
            'orders' => $orders,
            'userPoints' => (int) $user->loyalty_points,
            'pointTransactions' => $user->pointTransactions()
                ->with('order:id,order_code')
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()?->role === 'admin', 403);

        $order->load('items.product');

        return view('shop.orders.show', [
            'order' => $order,
        ]);
    }
}
