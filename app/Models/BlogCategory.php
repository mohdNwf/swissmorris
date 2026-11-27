<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * Store status as 'active' / 'inactive'. Accepts those values directly, or a
     * form checkbox value: checked ('active', 'on', '1', true) => active,
     * unchecked (null / missing) => inactive.
     */
    protected function status(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => in_array($value, ['active', 'on', '1', 1, true], true) ? 'active' : 'inactive',
        );
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = static::generateUniqueSlug($category->title);
            }
        });
    }

    public static function generateUniqueSlug($title)
    {
        $slug = \Illuminate\Support\Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$count;
            $count++;
        }

        return $slug;
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    public function scopeDatatable($query)
    {
        $request = request();
        if ($request->filled('search_term')) {
            $search = $request->search_term;
            $query->where('title', 'like', "%{$search}%");
        }

        return $query;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
