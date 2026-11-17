<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasImageUrl;

    protected $table = 'news';
    protected $guarded = [];
    protected $casts = ['published_at' => 'datetime', 'is_published' => 'boolean'];
    protected string $placeholderText = 'Berita';

    public const CATEGORIES = ['Pengumuman', 'Prestasi', 'Kegiatan'];

    /** Hanya berita yang sudah terbit dan tanggalnya sudah lewat. */
    public function scopePublished($q)
    {
        return $q->where('is_published', true)
            ->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderByDesc('published_at')->orderByDesc('id');
    }
}
