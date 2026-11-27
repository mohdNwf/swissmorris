<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A product filter group (Watch Type, Movement, Dial Colour …). The set is fixed
 * (AttributeSeeder); its values are managed in Admin → Masters → Product Attributes.
 */
class Attribute extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_multiple' => 'boolean',
    ];

    public function values()
    {
        return $this->hasMany(AttributeValue::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activeValues()
    {
        return $this->values()->where('status', 'active');
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
