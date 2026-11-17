<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryPhoto;

class GalleryController extends CrudController
{
    protected string $model = GalleryPhoto::class;
    protected string $route = 'admin.gallery';
    protected string $title = 'Galeri Kegiatan';
    protected string $singular = 'foto';
    protected string $uploadDir = 'galeri';
    protected string $hint = 'Tiga foto pertama (urutan terkecil) juga tampil di bagian "Kegiatan Sekolah" pada Beranda.';

    protected function columns(): array
    {
        return [
            ['name' => 'image', 'label' => 'Foto', 'type' => 'image'],
            ['name' => 'caption', 'label' => 'Keterangan'],
            ['name' => 'sort_order', 'label' => 'Urutan'],
            ['name' => 'is_active', 'label' => 'Tampil', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'required' => true, 'help' => 'JPG/PNG/WEBP, maksimal 4 MB'],
            ['name' => 'caption', 'label' => 'Keterangan foto', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
