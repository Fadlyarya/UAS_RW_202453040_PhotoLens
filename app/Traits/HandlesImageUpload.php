<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUpload
{
    /**
     * Store an uploaded image in the public storage disk.
     */
    protected function uploadPublicImage(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    /**
     * Replace an existing public image safely (delete old only after new is stored).
     */
    protected function replacePublicImage(UploadedFile $file, string $directory, ?string $oldPath): string
    {
        $newPath = $this->uploadPublicImage($file, $directory);
        $this->deletePublicImage($oldPath);

        return $newPath;
    }

    /**
     * Delete an image file from the public disk if it exists.
     */
    protected function deletePublicImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
