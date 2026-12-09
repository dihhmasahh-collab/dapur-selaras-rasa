<?php

namespace App\Services;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    public function storePublic(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    public function storePrivate(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'local');
    }

    public function delete(?string $path, string $disk = 'public'): void
    {
        if ($path === null || $path === '') {
            return;
        }

        /** @var Filesystem $filesystem */
        $filesystem = Storage::disk($disk);

        if ($filesystem->exists($path)) {
            $filesystem->delete($path);
        }
    }

    public function publicUrl(?string $path, ?string $fallback = null): ?string
    {
        if ($path === null || $path === '') {
            return $fallback;
        }

        if (! Storage::disk('public')->exists($path)) {
            return $fallback;
        }

        return Storage::disk('public')->url($path);
    }

    public function privatePath(string $path): string
    {
        return Storage::disk('local')->path($path);
    }
}
