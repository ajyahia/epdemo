<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

trait HandlesFileUploads
{
    public function uploadAndCopyToPublic(UploadedFile $file, string $folder = 'uploads', ?string $oldPath = null): string
    {
        // امسح الملف القديم لو موجود
        if ($oldPath) {
            $this->deleteFile($oldPath);
        }

        // خزّن الملف في storage/app/public/$folder
        $path = $file->store($folder, 'public');

        // المسارات
        $storagePath = storage_path('app/public/' . $path);
        $publicPath  = public_path('storage/' . $folder);

        // اتأكد إن الفولدر موجود
        if (!file_exists($publicPath)) {
            mkdir($publicPath, 0755, true);
        }

        // انسخ الملف إلى public/storage/$folder
        copy($storagePath, $publicPath . '/' . basename($path));

        return $path;
    }

    public function deleteFile(string $path): void
    {
        // امسح من storage
        $storagePath = storage_path('app/public/' . $path);
        if (File::exists($storagePath)) {
            File::delete($storagePath);
        }

        // امسح من public
        $publicPath = public_path('storage/' . $path);
        if (File::exists($publicPath)) {
            File::delete($publicPath);
        }
    }
}
