<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Model;

class ContactUsCms extends Model
{
    use FileTrait;

    protected $guarded = [];

    protected $fileDirectory = 'contact_us_cms';

    protected $casts = [
        'faqs' => 'array',
    ];

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'hero_image',
            'email_icon',
            'phone_icon',
            'address_icon',
        ];
    }

    /**
     * The single Contact Us CMS row, created on first use.
     */
    public static function current(): self
    {
        return static::firstOrCreate([]);
    }

    /**
     * Hero feature bullet points that have a value.
     */
    public function heroFeatures(): array
    {
        return array_values(array_filter([
            $this->hero_feature_1,
            $this->hero_feature_2,
            $this->hero_feature_3,
        ]));
    }

    /**
     * Google Maps directions URL for the office location.
     */
    public function directionsUrl(): ?string
    {
        return $this->location
            ? 'https://www.google.com/maps/search/?api=1&query='.urlencode(strip_tags($this->location))
            : null;
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            foreach (self::fileFields() as $field) {
                if ($model->$field) {
                    $model->deleteFileIfExists($model->$field);
                }
            }
        });
    }
}
