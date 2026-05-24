<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'type',
        'brand_id',
        'description',
        'nutrition_info',
        'usage_guide',
        'contraindications',
        'price',
        'sale_price',
        'stock',
        'is_active',
        'image',
        'gallery_images',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'gallery_images' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $product): void {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::random(6);
            }
        });
    }

    public function comboItems(): HasMany
    {
        return $this->hasMany(ProductComboItem::class, 'combo_product_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_combo_items',
            'combo_product_id',
            'item_product_id'
        )->withPivot('quantity');
    }

    public function usedInCombos(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_combo_items',
            'item_product_id',
            'combo_product_id'
        )->withPivot('quantity');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function getEffectivePriceAttribute(): int
    {
        return $this->sale_price ?: $this->price;
    }

    public function getPrimaryImageAttribute(): ?string
    {
        if ($this->image) {
            return $this->image;
        }

        if (is_array($this->gallery_images) && count($this->gallery_images) > 0) {
            return $this->gallery_images[0];
        }

        return null;
    }
}
