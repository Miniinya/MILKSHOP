<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cartService)
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        return view('shop.cart', [
            'cartItems' => $this->cartService->items(),
            'subtotal' => $this->cartService->subtotal(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::query()
            ->where('is_active', true)
            ->findOrFail($data['product_id']);

        if ($product->stock <= 0) {
            return back()->with('error', 'San pham da het hang.');
        }

        $this->cartService->add($product, (int) ($data['quantity'] ?? 1));

        return back()->with('success', 'Da them vao gio hang.');
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $this->cartService->update($productId, (int) $data['quantity']);

        return back()->with('success', 'Da cap nhat gio hang.');
    }

    public function destroy(int $productId): RedirectResponse
    {
        $this->cartService->remove($productId);

        return back()->with('success', 'Da xoa san pham khoi gio hang.');
    }
}
