<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use FileTrait, HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $fileDirectory = 'testimonial';

    protected $casts = [
        'rating' => 'integer',
    ];

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'image',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Datatable query with search filtering.
     */
    public function scopeDatatable($query)
    {
        $request = request();
        if ($request->filled('search_term')) {
            $search = $request->search_term;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('feedback', 'like', "%{$search}%");
            });
        }

        return $query->latest();
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($testimonial) {
            if ($testimonial->isForceDeleting()) {
                foreach (self::fileFields() as $field) {
                    if ($testimonial->{$field}) {
                        $testimonial->deleteFileIfExists($testimonial->{$field});
                    }
                }
            }
        });
    }
}
