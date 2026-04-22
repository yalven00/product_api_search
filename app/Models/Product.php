<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name', 'price', 'category_id', 'in_stock', 'rating'
    ];

    protected $casts = [
        'in_stock' => 'boolean',
        'price' => 'decimal:2',
        'rating' => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

  
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (!empty($filters['q'])) {
            $searchTerm = $filters['q'];
            $query->whereRaw("MATCH(name) AGAINST(? IN BOOLEAN MODE)", [$searchTerm . '*']);
        }

        if (isset($filters['price_from'])) {
            $query->where('price', '>=', (float) $filters['price_from']);
        }
        if (isset($filters['price_to'])) {
            $query->where('price', '<=', (float) $filters['price_to']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (isset($filters['in_stock']) && in_array($filters['in_stock'], ['true', 'false', true, false], true)) {
            $inStock = filter_var($filters['in_stock'], FILTER_VALIDATE_BOOLEAN);
            $query->where('in_stock', $inStock);
        }

        if (isset($filters['rating_from'])) {
            $query->where('rating', '>=', (float) $filters['rating_from']);
        }

        return $query;
    }


    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating_desc'=> $query->orderBy('rating', 'desc'),
            'newest'     => $query->orderBy('created_at', 'desc'),
            default      => $query->orderBy('id', 'asc'),
        };
    }
}

