<?php

namespace App\Http\Controllers\Admin;

use App\Models\Facility;

class FacilityController extends CrudController
{
    protected string $model = Facility::class;
    protected string $route = 'admin.facilities';
    protected string $title = 'Fasilitas';
    protected string $singular = 'fasilitas';
    protected string $uploadDir = 'fasilitas';

    protected function columns(): array
    {
        return [
            ['name' => 'image', 'label' => 'Foto', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Nama'],
            ['name' => 'sort_order', 'label' => 'Urutan'],
            ['name' => 'is_active', 'label' => 'Tampil', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama fasilitas', 'type' => 'text', 'rules' => 'required|string|max:120'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
            ['name' => 'image', 'label' => 'Foto', 'type' => 'image'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
