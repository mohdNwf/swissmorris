<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait FileTrait
{
    /**
     * Upload every file field present on the request and return [field => stored path].
     * The model's old file is deleted when it is replaced.
     */
    public static function handleImageUploads($request, array $fields, string $directory, $model = null): array
    {
        $uploads = [];

        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                if ($model && $model->{$field}) {
                    (new static)->deleteFileIfExists($model->{$field});
                }

                $uploads[$field] = (new static)->uploadFile($request->file($field), $directory);
            }
        }

        return $uploads;
    }

    public static function handleMultipleImageUploads(Request $request, string $field, string $directory, bool $replace = false, ?array $oldFiles = null): array
    {
        $paths = [];

        if ($request->hasFile($field)) {
            if ($replace && $oldFiles) {
                foreach ($oldFiles as $oldFile) {
                    (new static)->deleteFileIfExists($oldFile);
                }
            }

            foreach ($request->file($field) as $file) {
                $paths[] = (new static)->uploadFile($file, $directory);
            }
        }

        return $paths;
    }

    public function uploadFile($file, string $directory): string
    {
        $fileName = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();

        return $file->storeAs('uploads/'.$directory, $fileName, 'uploads');
    }

    public function deleteFileIfExists(?string $filePath): void
    {
        if ($filePath && Storage::disk('uploads')->exists($filePath)) {
            Storage::disk('uploads')->delete($filePath);
        }
    }
}
