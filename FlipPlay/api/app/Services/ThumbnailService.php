<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ThumbnailService
{
    public function store(UploadedFile $file): string
    {
        return $file->store('thumbnails', 'public');
    }

    public function replace(?string $oldPath, UploadedFile $file): string
    {
        $newPath = $this->store($file);
        $this->delete($oldPath);
        return $newPath;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
