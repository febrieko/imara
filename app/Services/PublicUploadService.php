<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PublicUploadService
{
    /**
     * Simpan gambar ke public/uploads/{folder}/{masjidId}/ agar langsung bisa diakses di cPanel tanpa storage:link.
     */
    public function saveImage(?UploadedFile $file, ?string $base64Data, int $masjidId, string $folder, ?string $oldPath = null): ?string
    {
        $relativeDir = "uploads/{$folder}/{$masjidId}";
        $absoluteDir = public_path($relativeDir);

        $newRelativePath = null;

        if ($base64Data && preg_match('/^data:image\/(png|jpe?g|webp);base64,(.+)$/i', $base64Data, $matches)) {
            $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
            $binary = base64_decode($matches[2], true);

            if ($binary !== false) {
                File::ensureDirectoryExists($absoluteDir);
                $filename = now()->format('Ymd_His') . '_' . Str::random(8) . '.' . $ext;
                File::put($absoluteDir . DIRECTORY_SEPARATOR . $filename, $binary);
                $newRelativePath = $relativeDir . '/' . $filename;
            }
        } elseif ($file && $file->isValid()) {
            File::ensureDirectoryExists($absoluteDir);
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = now()->format('Ymd_His') . '_' . Str::random(8) . '.' . $ext;
            $file->move($absoluteDir, $filename);
            $newRelativePath = $relativeDir . '/' . $filename;
        }

        if ($newRelativePath && $oldPath && str_starts_with($oldPath, 'uploads/')) {
            $oldFull = public_path($oldPath);
            if (File::exists($oldFull)) {
                File::delete($oldFull);
            }
        }

        return $newRelativePath;
    }
}

