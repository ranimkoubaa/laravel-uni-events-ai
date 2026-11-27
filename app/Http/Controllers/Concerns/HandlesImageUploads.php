<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUploads
{
    /**
     * Enregistre l'image et remplace l'ancienne.
     */
    protected function saveImage(?UploadedFile $file, string $folder, ?string $current = null): ?string
    {
        if (! $file) {
            return $current;
        }

        $this->deleteImage($current);

        return $file->store('uploads/'.$folder, 'uploads');
    }

    protected function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            Storage::disk('uploads')->delete($path);
        }
    }
}
