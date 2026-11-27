<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LegalDocument extends Model
{
    use FileTrait;

    protected $table = 'legal_documents';

    protected $guarded = [];

    protected $fileDirectory = 'legal_documents';

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($document) {
            $slug = empty($document->slug) ? Str::slug($document->title) : Str::slug($document->slug);
            $originalSlug = $slug;
            $count = 1;

            while (static::where('slug', $slug)->where('id', '!=', $document->id)->exists()) {
                $slug = $originalSlug.'-'.$count;
                $count++;
            }
            $document->slug = $slug;
        });

        static::creating(function ($document) {
            // No sort order given (empty or 0): place the new document last
            if ((int) $document->sort_order <= 0) {
                $document->sort_order = ((int) static::max('sort_order')) + 1;
            }
        });

        // Sort order left empty on edit: keep the current position
        static::updating(function ($document) {
            if ($document->sort_order === null || $document->sort_order === '') {
                $document->sort_order = $document->getOriginal('sort_order') ?? 0;
            }
        });

        static::deleting(function ($document) {
            foreach (self::fileFields() as $field) {
                if ($document->{$field}) {
                    $document->deleteFileIfExists($document->{$field});
                }
            }
        });
    }

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [];
    }

    /**
     * Scope a query to only include active documents.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope a query to order by sort_order ascending.
     */
    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
}
