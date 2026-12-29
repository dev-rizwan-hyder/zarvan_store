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

    #[Fillable(['category_id', 'name', 'slug', 'sku', 'description', 'price', 'sale_price', 'stock', 'attributes', 'option_prices', 'thumbnail', 'is_active'])]
    protected $fillable = ['category_id', 'name', 'slug', 'sku', 'description', 'price', 'sale_price', 'stock', 'attributes', 'option_prices', 'thumbnail', 'is_active'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'stock' => 'integer',
            'attributes' => 'array',
            'option_prices' => 'array',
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

    /**
     * Build a canonical sorted key for an option combination, e.g. "RAM:16GB|Storage:512GB".
     */
    public static function optionCombinationKey(array $options): string
    {
        $clean = [];
        foreach ($options as $name => $value) {
            $k = trim((string) $name);
            $v = is_array($value) ? trim((string) ($value[0] ?? '')) : trim((string) $value);
            if ($k !== '' && $v !== '') {
                $clean[$k] = $v;
            }
        }
        ksort($clean, SORT_NATURAL | SORT_FLAG_CASE);

        $parts = [];
        foreach ($clean as $k => $v) {
            $parts[] = $k.':'.$v;
        }

        return implode('|', $parts);
    }

    /**
     * Resolve authoritative unit price and optional sale price for a selected option combination.
     * Falls back to base product price/sale_price when no custom option price is configured.
     *
     * @return array{price: float, sale_price: float|null, effective_price: float}
     */
    public function resolvePrice(?array $selectedOptions = null): array
    {
        $basePrice = (float) $this->price;
        $baseSale = $this->sale_price !== null && (float) $this->sale_price > 0
            ? (float) $this->sale_price
            : null;

        $map = is_array($this->option_prices) ? $this->option_prices : [];
        if (! empty($selectedOptions) && ! empty($map)) {
            $key = self::optionCombinationKey($selectedOptions);
            if ($key !== '' && array_key_exists($key, $map)) {
                $entry = $map[$key];
                if (is_array($entry)) {
                    $price = isset($entry['price']) && $entry['price'] !== '' && $entry['price'] !== null
                        ? (float) $entry['price']
                        : $basePrice;
                    $sale = isset($entry['sale_price']) && $entry['sale_price'] !== '' && $entry['sale_price'] !== null
                        ? (float) $entry['sale_price']
                        : null;
                    if ($sale !== null && $sale <= 0) {
                        $sale = null;
                    }

                    return [
                        'price' => $price,
                        'sale_price' => $sale,
                        'effective_price' => $sale ?? $price,
                    ];
                } elseif (is_numeric($entry)) {
                    $price = (float) $entry;

                    return [
                        'price' => $price,
                        'sale_price' => null,
                        'effective_price' => $price,
                    ];
                }
            }
        }

        return [
            'price' => $basePrice,
            'sale_price' => $baseSale,
            'effective_price' => $baseSale ?? $basePrice,
        ];
    }
}
