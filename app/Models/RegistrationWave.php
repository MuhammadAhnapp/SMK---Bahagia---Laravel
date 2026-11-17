<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationWave extends Model
{
    protected $guarded = [];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];

    /** Gelombang yang sedang berjalan menurut tanggal hari ini (null jika tidak ada). */
    public static function current(): ?self
    {
        $today = now()->toDateString();

        return static::query()->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderBy('start_date')->first();
    }

    public function getFeeLabelAttribute(): string
    {
        return 'Rp ' . number_format($this->fee, 0, ',', '.');
    }
}
