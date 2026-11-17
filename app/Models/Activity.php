<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];

    public const TYPES = [
        'ekstrakurikuler' => 'Ekstrakurikuler',
        'organisasi' => 'Organisasi Siswa',
        'akademik' => 'Kegiatan Akademik',
        'nonakademik' => 'Kegiatan Nonakademik',
        'budaya' => 'Lingkungan & Budaya Sekolah (halaman Profil)',
        'keunggulan' => 'Mengapa Memilih Kami (Beranda)',
    ];

    /** Label singkat untuk tab di admin */
    public const SHORT = [
        'ekstrakurikuler' => 'Ekstrakurikuler',
        'organisasi' => 'Organisasi Siswa',
        'akademik' => 'Akademik',
        'nonakademik' => 'Nonakademik',
        'budaya' => 'Budaya Sekolah (Profil)',
        'keunggulan' => 'Keunggulan (Beranda)',
    ];

    public function scopeOfType($q, string $type)
    {
        return $q->where('type', $type)->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
