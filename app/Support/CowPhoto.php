<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CowPhoto
{
    public static function store(UploadedFile $file): string|false
    {
        try {
            return $file->store('cows', config('cows.photo_disk')) ?: false;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            Storage::disk(config('cows.photo_disk'))->delete($path);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function failedMessage(): string
    {
        return __('The photo could not be saved. Please check the storage settings and try again.');
    }
}
