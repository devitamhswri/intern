<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'sku', 'price', 'description', 'is_active', 'category_id', 'stock', 'metadata'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp '.number_format($this->price, 0, ',', '.'),
        );
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->where('stock', '<', 10)->where('is_active', true);
    }

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }
}
