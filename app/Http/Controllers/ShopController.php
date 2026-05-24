<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with(['items', 'brand', 'tags'])
            ->withAvg('approvedReviews as rating_avg', 'rating')
            ->withCount('approvedReviews');

        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('type') && in_array($request->type, ['single', 'combo'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', (int) $request->brand_id);
        }

        $tagFilters = [
            'age_tag' => 'age',
            'need_tag' => 'need',
            'form_tag' => 'form',
        ];
        foreach ($tagFilters as $requestKey => $type) {
            if ($request->filled($requestKey)) {
                $tagId = (int) $request->input($requestKey);
                $query->whereHas('tags', function ($tagQuery) use ($tagId, $type) {
                    $tagQuery
                        ->where('tags.id', $tagId)
                        ->where('tags.type', $type)
                        ->where('tags.is_active', true);
                });
            }
        }

        if ($request->filled('price_from')) {
            $query->where('price', '>=', (int) $request->price_from);
        }

        if ($request->filled('price_to')) {
            $query->where('price', '<=', (int) $request->price_to);
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        $featuredCombos = Product::query()
            ->where('is_active', true)
            ->where('type', 'combo')
            ->with(['brand', 'tags'])
            ->latest()
            ->take(4)
            ->get();

        return view('shop.index', [
            'products' => $products,
            'featuredCombos' => $featuredCombos,
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(),
            'ageTags' => Tag::query()->where('type', 'age')->where('is_active', true)->orderBy('name')->get(),
            'needTags' => Tag::query()->where('type', 'need')->where('is_active', true)->orderBy('name')->get(),
            'formTags' => Tag::query()->where('type', 'form')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'items',
            'brand',
            'tags',
            'approvedReviews.user',
        ]);

        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'tags'])
            ->latest()
            ->take(4)
            ->get();

        $canReview = false;
        if (auth()->check()) {
            $hasPurchased = OrderItem::query()
                ->where('product_id', $product->id)
                ->whereHas('order', function ($orderQuery) {
                    $orderQuery
                        ->where('user_id', auth()->id())
                        ->where('payment_status', 'paid');
                })
                ->exists();

            $hasReviewed = Review::query()
                ->where('product_id', $product->id)
                ->where('user_id', auth()->id())
                ->exists();

            $canReview = $hasPurchased && !$hasReviewed;
        }

        return view('shop.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'canReview' => $canReview,
        ]);
    }
}
