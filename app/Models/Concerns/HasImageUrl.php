<?php

namespace App\Models\Concerns;

use App\Support\Uploads;

trait HasImageUrl
{
    /** Nama kolom gambar; model dapat menimpa lewat properti $imageColumn. */
    public function getImageUrlAttribute(): string
    {
        $col = $this->imageColumn ?? 'image';

        return Uploads::url($this->{$col}, $this->placeholderText ?? 'Foto');
    }
}
