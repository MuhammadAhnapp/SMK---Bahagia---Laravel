<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $guarded = [];
    protected $casts = ['tgl_lahir' => 'date', 'yatim' => 'boolean', 'pindahan' => 'boolean'];

    public const STATUSES = ['Menunggu verifikasi', 'Sedang diverifikasi', 'Diterima', 'Ditolak'];

    public const BADGES = [
        'Menunggu verifikasi' => 'warning text-dark',
        'Sedang diverifikasi' => 'info text-dark',
        'Diterima' => 'success',
        'Ditolak' => 'danger',
    ];

    public const DOC_LABELS = [
        'foto' => 'Pas foto',
        'formulir' => 'Formulir pendaftaran',
        'kk' => 'Kartu Keluarga (KK)',
        'akta' => 'Akta kelahiran',
        'ijazah' => 'Ijazah / Surat Keterangan Lulus',
        'surat_kematian' => 'Surat kematian orang tua',
        'mutasi' => 'Surat pindah / mutasi',
        'skbb' => 'SKBB',
        'sktm' => 'SKTM',
    ];

    public function documents()
    {
        return $this->hasMany(RegistrationDocument::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function getBadgeAttribute(): string
    {
        return self::BADGES[$this->status] ?? 'secondary';
    }
}
