<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoadmapStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'nutrition_roadmap_id',
        'product_id',
        'step_order',
        'title',
        'description',
    ];

    public function roadmap(): BelongsTo
    {
        return $this->belongsTo(NutritionRoadmap::class, 'nutrition_roadmap_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
