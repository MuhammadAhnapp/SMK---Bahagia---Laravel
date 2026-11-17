<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;

class SliderController extends CrudController
{
    protected string $model = Slider::class;
    protected string $route = 'admin.sliders';
    protected string $title = 'Slider Beranda';
    protected string $singular = 'slider';
    protected string $uploadDir = 'slider';
    protected string $hint = 'Poster/foto yang bergeser otomatis di bagian atas halaman Beranda. Gunakan foto lebar (landscape).';

    protected function columns(): array
    {
        return [
            ['name' => 'image', 'label' => 'Foto', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Judul'],
            ['name' => 'sort_order', 'label' => 'Urutan'],
            ['name' => 'is_active', 'label' => 'Tampil', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:200'],
            ['name' => 'badge', 'label' => 'Label kecil (opsional)', 'type' => 'text', 'rules' => 'nullable|string|max:60', 'help' => 'Contoh: Sejak 2008', 'col' => 6],
            ['name' => 'subtitle', 'label' => 'Keterangan (opsional)', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
            ['name' => 'image', 'label' => 'Foto slider', 'type' => 'image', 'required' => true, 'help' => 'JPG/PNG/WEBP, maksimal 4 MB'],
            ['name' => 'button_text', 'label' => 'Tombol 1: teks', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'col' => 6],
            ['name' => 'button_url', 'label' => 'Tombol 1: tautan', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'help' => 'Contoh: /ppdb atau /profil', 'col' => 6],
            ['name' => 'button2_text', 'label' => 'Tombol 2: teks', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'col' => 6],
            ['name' => 'button2_url', 'label' => 'Tombol 2: tautan', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999', 'col' => 6, 'help' => 'Angka kecil tampil lebih dulu'],
            ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
