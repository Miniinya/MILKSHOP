<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $orderItem = OrderItem::query()
            ->where('product_id', $product->id)
            ->whereHas('order', function ($orderQuery) {
                $orderQuery
                    ->where('user_id', auth()->id())
                    ->where('payment_status', 'paid');
            })
            ->latest('id')
            ->first();

        if (!$orderItem) {
            return back()->with('error', 'Ban chi co the danh gia sau khi mua va thanh toan san pham.');
        }

        $exists = Review::query()
            ->where('product_id', $product->id)
            ->where('user_id', auth()->id())
            ->where('order_id', $orderItem->order_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Ban da gui danh gia cho san pham nay.');
        }

        Review::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'order_id' => $orderItem->order_id,
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Cam on ban da danh gia.');
    }
}
