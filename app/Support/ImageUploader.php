<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageUploader
{
    public function store(UploadedFile $file, string $folder): string
    {
        $directory = trim((string) config('portal.uploads.directory', 'portal'), '/');
        $folder = trim($folder, '/');
        $targetDirectory = trim($directory.'/'.$folder, '/');

        $storedPath = $file->store($targetDirectory, config('filesystems.default'));

        if (! is_string($storedPath) || $storedPath === '') {
            throw new RuntimeException('Gagal menyimpan berkas gambar ke penyimpanan.');
        }

        return $storedPath;
    }

    public function delete(?string $path): void
    {
        if (! $this->isManagedPath($path)) {
            return;
        }

        $normalizedPath = trim((string) $path);
        $disk = Storage::disk(config('filesystems.default'));

        if ($disk->exists($normalizedPath)) {
            $disk->delete($normalizedPath);
        }
    }

    public function replace(?string $oldPath, ?UploadedFile $newFile, string $folder, bool $remove = false): ?string
    {
        if ($newFile !== null) {
            $newPath = $this->store($newFile, $folder);
            $this->delete($oldPath);

            return $newPath;
        }

        if ($remove) {
            $this->delete($oldPath);

            return null;
        }

        return $oldPath;
    }

    private function isManagedPath(?string $path): bool
    {
        if (! is_string($path)) {
            return false;
        }

        $normalizedPath = trim($path);

        return $normalizedPath !== ''
            && ! Str::startsWith($normalizedPath, ['images/', 'http://', 'https://', '/']);
    }
}
