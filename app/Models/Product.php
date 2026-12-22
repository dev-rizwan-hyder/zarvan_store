<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    #[Fillable(['category_id', 'name', 'slug', 'sku', 'description', 'price', 'sale_price', 'stock', 'attributes', 'thumbnail', 'is_active'])]
    protected $fillable = ['category_id', 'name', 'slug', 'sku', 'description', 'price', 'sale_price', 'stock', 'attributes', 'thumbnail', 'is_active'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'stock' => 'integer',
            'attributes' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => str($value)->slug(),
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getSalePriceAttribute($value)
    {
        return $value;
    }

    public function getEffectivePriceAttribute()
    {
        return $this->sale_price ?: $this->price;
    }

    public function isOnSale(): bool
    {
        return (bool) $this->sale_price;
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}
