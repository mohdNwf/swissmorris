<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AttributeValue extends Model
{
    protected $guarded = [];

    protected $attributes = [
        'status' => 'active',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($value) {
            // No sort order given: place the new value last in its group
            if ((int) $value->sort_order <= 0) {
                $value->sort_order = ((int) static::where('attribute_id', $value->attribute_id)->max('sort_order')) + 1;
            }
        });

        static::saving(function ($value) {
            $value->slug = static::makeSlug($value->value);
        });
    }

    /**
     * URL-safe slug for filter links, e.g. "Black & Red" => "black-and-red", ">46 mm" => "over-46-mm".
     */
    public static function makeSlug(string $value): string
    {
        return Str::slug(str_replace(['&', '>', '<', '/'], [' and ', 'over ', 'under ', '-'], $value)) ?: Str::random(6);
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_attribute_value');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
