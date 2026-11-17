<?php

namespace App\Http\Controllers\Admin;

use App\Models\RegistrationWave;

class WaveController extends CrudController
{
    protected string $model = RegistrationWave::class;
    protected string $route = 'admin.waves';
    protected string $title = 'Gelombang PPDB';
    protected string $singular = 'gelombang';
    protected string $hint = 'Gelombang yang tanggalnya mencakup hari ini otomatis menjadi "Sedang dibuka", dan biayanya dipakai untuk pendaftar jalur Non-PSG. Perbarui tanggal setiap tahun ajaran baru.';

    protected function query()
    {
        return RegistrationWave::query()->orderBy('start_date');
    }

    protected function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Gelombang'],
            ['name' => 'start_date', 'label' => 'Mulai', 'type' => 'date'],
            ['name' => 'end_date', 'label' => 'Selesai', 'type' => 'date'],
            ['name' => 'fee', 'label' => 'Biaya Non-PSG', 'type' => 'money'],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama gelombang', 'type' => 'text', 'rules' => 'required|string|max:60', 'col' => 6, 'help' => 'Contoh: Gelombang 1'],
            ['name' => 'period_label', 'label' => 'Keterangan periode', 'type' => 'text', 'rules' => 'nullable|string|max:80', 'col' => 6, 'help' => 'Contoh: November - Januari'],
            ['name' => 'start_date', 'label' => 'Tanggal mulai', 'type' => 'date', 'rules' => 'required|date', 'col' => 6],
            ['name' => 'end_date', 'label' => 'Tanggal selesai', 'type' => 'date', 'rules' => 'required|date|after_or_equal:start_date', 'col' => 6],
            ['name' => 'fee', 'label' => 'Biaya jalur Non-PSG (Rp)', 'type' => 'money', 'rules' => 'required|integer|min:0|max:100000000', 'col' => 6, 'help' => 'Tulis angka saja, contoh: 2600000 (titik boleh, akan dihapus otomatis)'],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
