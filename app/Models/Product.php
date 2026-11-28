<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Product extends Model
{
    use FileTrait, HasFactory, SoftDeletes;

    public const GENDERS = [
        'men' => 'Men',
        'women' => 'Women',
        'unisex' => 'Unisex',
    ];

    public const STOCK_STATUSES = [
        'in_stock' => 'In Stock',
        'out_of_stock' => 'Out of Stock',
    ];

    protected $guarded = [];

    protected $casts = [
        'images' => 'array',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'offer_price' => 'decimal:2',
    ];

    protected $fileDirectory = 'product';

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'thumbnail_image',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            // Slug left empty: build it from the name. Always kept URL-safe and unique.
            $product->slug = static::generateUniqueSlug($product->slug ?: $product->name, $product->id);
        });

        static::forceDeleted(function ($product) {
            $product->deleteFileIfExists($product->thumbnail_image);
            foreach ($product->images ?? [] as $path) {
                $product->deleteFileIfExists($path);
            }
        });
    }

    public static function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $slug = Str::slug($value) ?: 'product';
        $original = $slug;
        $count = 1;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original.'-'.$count++;
        }

        return $slug;
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class)->withTrashed();
    }

    /**
     * Enquiries sent about this watch.
     */
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * Every selected filter value (watch type, movement, features …).
     */
    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attribute_value');
    }

    /**
     * Selected values of one attribute, e.g. $product->spec('movement') => ['Automatic'].
     */
    public function spec(string $code): Collection
    {
        return $this->attributeValues
            ->filter(fn ($value) => $value->attribute?->code === $code)
            ->pluck('value');
    }

    /**
     * Price the customer pays: the offer price when it is lower than the price.
     */
    public function getFinalPriceAttribute(): float
    {
        return $this->has_offer ? (float) $this->offer_price : (float) $this->price;
    }

    public function getHasOfferAttribute(): bool
    {
        return $this->offer_price !== null && (float) $this->offer_price > 0 && (float) $this->offer_price < (float) $this->price;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Products having any of the given value ids within each attribute, e.g.
     * ->withAttributeValues([[1, 2], [7]]) = (value 1 OR 2) AND value 7.
     */
    public function scopeWithAttributeValues($query, array $groups)
    {
        foreach ($groups as $ids) {
            $ids = array_filter((array) $ids);
            if ($ids) {
                $query->whereHas('attributeValues', fn ($q) => $q->whereIn('attribute_values.id', $ids));
            }
        }

        return $query;
    }
}
