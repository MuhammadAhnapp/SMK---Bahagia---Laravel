<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasImageUrl;

    protected $table = 'staff';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];
    protected string $imageColumn = 'photo';
    protected string $placeholderText = 'Foto Guru';

    public const GROUPS = ['Yayasan' => 'Pengurus Yayasan', 'Guru' => 'Guru dan Tenaga Pendidik'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
