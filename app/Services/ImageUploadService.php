<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    protected string $disk;

    public function __construct()
    {
        $this->disk = config('filesystems.default', 'public');
    }

    public function uploadAvatar(UploadedFile $file, $user): string
    {
        $path = $file->store('avatars', $this->disk);

        return $this->getPublicUrl($path);
    }

    public function uploadImage(UploadedFile $file, string $folder = 'user-images'): array
    {
        $path = $file->store($folder, $this->disk);

        return [
            'url' => $this->getPublicUrl($path),
            'path' => $path,
        ];
    }

    public function delete(string $path): bool
    {
        return Storage::disk($this->disk)->delete($path);
    }

    protected function getPublicUrl(string $path): string
    {
        return Storage::disk($this->disk)->url($path);
    }
}
