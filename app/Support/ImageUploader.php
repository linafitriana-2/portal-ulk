<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploader
{
    public function store(UploadedFile $file, string $folder): string
    {
        $directory = trim((string) config('portal.uploads.directory', 'portal'), '/');
        $folder = trim($folder, '/');

        return $file->store($directory.'/'.$folder, config('portal.uploads.disk'));
    }

    public function delete(?string $path): void
    {
        if (! $this->isManagedPath($path)) {
            return;
        }

        $disk = Storage::disk(config('portal.uploads.disk'));

        if ($disk->exists($path)) {
            $disk->delete($path);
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
        return is_string($path)
            && $path !== ''
            && ! Str::startsWith($path, ['images/', 'http://', 'https://']);
    }
}
