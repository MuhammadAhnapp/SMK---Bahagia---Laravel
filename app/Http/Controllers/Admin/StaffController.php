<?php

namespace App\Http\Controllers\Admin;

use App\Models\Staff;

class StaffController extends CrudController
{
    protected string $model = Staff::class;
    protected string $route = 'admin.staff';
    protected string $title = 'Guru & Pengurus Yayasan';
    protected string $singular = 'data guru/pengurus';
    protected string $uploadDir = 'guru';

    protected function query()
    {
        return Staff::query()->orderBy('group', 'desc')->orderBy('sort_order')->orderBy('id');
    }

    protected function columns(): array
    {
        return [
            ['name' => 'photo', 'label' => 'Foto', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Nama'],
            ['name' => 'position', 'label' => 'Jabatan'],
            ['name' => 'group', 'label' => 'Kelompok', 'type' => 'map', 'options' => Staff::GROUPS],
            ['name' => 'is_active', 'label' => 'Tampil', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama (beserta gelar)', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['name' => 'position', 'label' => 'Jabatan', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['name' => 'group', 'label' => 'Kelompok', 'type' => 'select', 'options' => Staff::GROUPS, 'rules' => 'required|in:' . implode(',', array_keys(Staff::GROUPS)), 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999', 'col' => 6],
            ['name' => 'photo', 'label' => 'Foto', 'type' => 'image', 'help' => 'Disarankan foto persegi'],
            ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
