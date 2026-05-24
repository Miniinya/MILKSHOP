<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ProductComboItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'combo_product_id',
        'item_product_id',
        'quantity',
    ];

    public function combo(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'combo_product_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'item_product_id');
    }
}
