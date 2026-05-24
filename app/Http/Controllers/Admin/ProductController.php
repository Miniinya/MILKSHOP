<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query();

        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('type') && in_array($request->type, ['single', 'combo'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->stock_filter == 'low') {
            $query->where('stock', '<=', 10);
        }

        if ($request->stock_filter == 'out') {
            $query->where('stock', 0);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        $products = $query->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'singleProducts' => Product::query()
                ->where('type', 'single')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(),
            'ageTags' => Tag::query()->where('type', 'age')->where('is_active', true)->orderBy('name')->get(),
            'needTags' => Tag::query()->where('type', 'need')->where('is_active', true)->orderBy('name')->get(),
            'formTags' => Tag::query()->where('type', 'form')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'type' => 'required|in:single,combo',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'price' => 'required|integer|min:0',
            'sale_price' => 'nullable|integer|min:0|lte:price',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'nutrition_info' => 'nullable|string',
            'usage_guide' => 'nullable|string',
            'contraindications' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:tags,id',
            'images' => 'nullable|array|max:12',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'combo_items' => 'nullable|array',
            'combo_items.*.product_id' => 'required_with:combo_items|integer|exists:products,id',
            'combo_items.*.quantity' => 'required_with:combo_items|integer|min:1',
        ]);

        DB::transaction(function () use ($data, $request) {
            $galleryImages = $this->storeUploadedImages($request, []);
            $imagePath = $galleryImages[0] ?? null;

            $product = Product::create([
                'name' => $data['name'],
                'type' => $data['type'],
                'brand_id' => $data['brand_id'] ?? null,
                'description' => $data['description'] ?? null,
                'nutrition_info' => $data['nutrition_info'] ?? null,
                'usage_guide' => $data['usage_guide'] ?? null,
                'contraindications' => $data['contraindications'] ?? null,
                'price' => $data['price'],
                'sale_price' => $data['sale_price'] ?? null,
                'stock' => $data['stock'],
                'is_active' => (bool) ($data['is_active'] ?? true),
                'image' => $imagePath,
                'gallery_images' => $galleryImages ?: null,
            ]);

            $product->tags()->sync($data['tag_ids'] ?? []);
            $this->syncComboItems($product, $data['combo_items'] ?? []);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit($id): View
    {
        $product = Product::with(['items', 'tags'])->findOrFail($id);

        return view('admin.products.edit', [
            'product' => $product,
            'singleProducts' => Product::query()
                ->where('type', 'single')
                ->where('id', '!=', $product->id)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(),
            'ageTags' => Tag::query()->where('type', 'age')->where('is_active', true)->orderBy('name')->get(),
            'needTags' => Tag::query()->where('type', 'need')->where('is_active', true)->orderBy('name')->get(),
            'formTags' => Tag::query()->where('type', 'form')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'type' => 'required|in:single,combo',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'price' => 'required|integer|min:0',
            'sale_price' => 'nullable|integer|min:0|lte:price',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'nutrition_info' => 'nullable|string',
            'usage_guide' => 'nullable|string',
            'contraindications' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:tags,id',
            'images' => 'nullable|array|max:12',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'replace_images' => 'nullable|boolean',
            'combo_items' => 'nullable|array',
            'combo_items.*.product_id' => 'required_with:combo_items|integer|exists:products,id',
            'combo_items.*.quantity' => 'required_with:combo_items|integer|min:1',
        ]);

        DB::transaction(function () use ($product, $data, $request) {
            $galleryImages = is_array($product->gallery_images) ? $product->gallery_images : [];
            $replaceImages = $request->boolean('replace_images');

            if ($replaceImages && $request->hasFile('images')) {
                $this->deleteImages(array_values(array_unique(array_merge($galleryImages, [$product->image]))));
                $galleryImages = [];
            }

            $galleryImages = $this->storeUploadedImages($request, $galleryImages);

            $primaryImage = $product->image;
            if ($replaceImages && !empty($galleryImages)) {
                $primaryImage = $galleryImages[0];
            }
            if ($primaryImage && !Storage::disk('public')->exists($primaryImage)) {
                $primaryImage = null;
            }
            if (!$primaryImage && !empty($galleryImages)) {
                $primaryImage = $galleryImages[0];
            }

            $product->update([
                'name' => $data['name'],
                'type' => $data['type'],
                'brand_id' => $data['brand_id'] ?? null,
                'description' => $data['description'] ?? null,
                'nutrition_info' => $data['nutrition_info'] ?? null,
                'usage_guide' => $data['usage_guide'] ?? null,
                'contraindications' => $data['contraindications'] ?? null,
                'price' => $data['price'],
                'sale_price' => $data['sale_price'] ?? null,
                'stock' => $data['stock'],
                'is_active' => (bool) ($data['is_active'] ?? true),
                'image' => $primaryImage,
                'gallery_images' => $galleryImages ?: null,
            ]);

            $product->tags()->sync($data['tag_ids'] ?? []);
            $this->syncComboItems($product, $data['combo_items'] ?? []);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy($id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $allImages = array_values(array_unique(array_merge(
            is_array($product->gallery_images) ? $product->gallery_images : [],
            [$product->image]
        )));
        $this->deleteImages($allImages);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }

    private function syncComboItems(Product $product, array $comboItems): void
    {
        $product->comboItems()->delete();

        if ($product->type !== 'combo') {
            return;
        }

        collect($comboItems)
            ->filter(function ($row) use ($product) {
                return !empty($row['product_id'])
                    && (int) $row['product_id'] !== (int) $product->id
                    && !empty($row['quantity']);
            })
            ->groupBy('product_id')
            ->each(function ($rows, $productId) use ($product) {
                $quantity = (int) collect($rows)->sum('quantity');

                $product->comboItems()->create([
                    'item_product_id' => $productId,
                    'quantity' => max(1, $quantity),
                ]);
            });
    }

    private function storeUploadedImages(Request $request, array $existingImages = []): array
    {
        $existingImages = array_values(array_filter($existingImages));

        if (!$request->hasFile('images')) {
            return $existingImages;
        }

        $uploadedImages = collect($request->file('images'))
            ->filter()
            ->map(function ($file) {
                return $file->store('products/gallery', 'public');
            })
            ->values()
            ->all();

        return array_values(array_unique(array_merge($existingImages, $uploadedImages)));
    }

    private function deleteImages(array $images, array $except = []): void
    {
        $deleteList = collect($images)
            ->filter()
            ->reject(function ($path) use ($except) {
                return in_array($path, $except, true);
            })
            ->values()
            ->all();

        if (!empty($deleteList)) {
            Storage::disk('public')->delete($deleteList);
        }
    }
}
