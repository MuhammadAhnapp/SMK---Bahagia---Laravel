<?php

namespace App\Http\Controllers\Admin;

use App\Models\Major;

class MajorController extends CrudController
{
    protected string $model = Major::class;
    protected string $route = 'admin.majors';
    protected string $title = 'Jurusan';
    protected string $singular = 'jurusan';
    protected string $uploadDir = 'jurusan';
    protected string $hint = 'Jurusan yang aktif otomatis muncul di halaman Beranda, Jurusan, dan pilihan formulir PPDB.';

    protected function columns(): array
    {
        return [
            ['name' => 'image', 'label' => 'Foto', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Nama jurusan'],
            ['name' => 'psg_available', 'label' => 'Boleh PSG', 'type' => 'bool'],
            ['name' => 'quota', 'label' => 'Kuota'],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama jurusan', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
            ['name' => 'prospects', 'label' => 'Prospek kerja lulusan', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000', 'help' => 'Satu prospek per baris'],
            ['name' => 'image', 'label' => 'Foto jurusan', 'type' => 'image'],
            ['name' => 'psg_available', 'label' => 'Tersedia untuk jalur PSG (gratis)', 'type' => 'checkbox', 'default' => true, 'help' => 'Hilangkan centang untuk jurusan yang selalu Non-PSG (berbayar), misalnya jurusan baru.'],
            ['name' => 'quota', 'label' => 'Kuota siswa', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:1000', 'default' => 36, 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Aktif (tampil & bisa dipilih saat daftar)', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
