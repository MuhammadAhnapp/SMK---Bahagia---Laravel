<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    use HasImageUrl;

    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'psg_available' => 'boolean'];
    protected string $placeholderText = 'Jurusan';

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getProspectListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->prospects))));
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
