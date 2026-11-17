<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Gambar yang diunggah admin disimpan langsung di folder public/uploads,
 * jadi TIDAK perlu "php artisan storage:link" (sering bermasalah di Windows).
 * Gambar bawaan frontend ada di public/assets/images dan tidak pernah dihapus.
 */
class Uploads
{
    public static function save(UploadedFile $file, string $dir): string
    {
        $name = Str::random(24) . '.' . strtolower($file->extension() ?: 'jpg');
        $file->move(public_path('uploads/' . $dir), $name);

        return 'uploads/' . $dir . '/' . $name;
    }

    /** Hapus file hanya jika memang hasil unggahan admin. */
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && !str_contains($path, '..')) {
            File::delete(public_path($path));
        }
    }

    public static function url(?string $path, string $placeholder = 'Foto'): string
    {
        if (!$path) {
            return 'https://placehold.co/600x380/0B2A5B/F2B705?text=' . urlencode($placeholder);
        }

        return str_starts_with($path, 'http') ? $path : asset($path);
    }
}
