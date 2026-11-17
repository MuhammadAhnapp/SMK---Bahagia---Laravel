<?php

namespace App\Http\Controllers\Admin;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;

class ActivityController extends CrudController
{
    protected string $model = Activity::class;
    protected string $route = 'admin.activities';
    protected string $title = 'Kegiatan & Konten Daftar';
    protected string $singular = 'kegiatan';
    protected string $hint = 'Satu tabel untuk beberapa daftar di website: ekstrakurikuler, organisasi siswa, kegiatan akademik/nonakademik, budaya sekolah (halaman Profil), dan "Mengapa Memilih Kami" (Beranda). Pilih jenisnya pada kolom "Jenis".';

    protected function query()
    {
        $q = Activity::query()->orderBy('type')->orderBy('sort_order')->orderBy('id');
        $jenis = request()->query('jenis');
        if ($jenis && isset(Activity::TYPES[$jenis])) {
            $q->where('type', $jenis);
        }

        return $q;
    }

    protected function tabs(): array
    {
        $counts = Activity::query()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
        $tabs = [];
        foreach (Activity::SHORT as $key => $label) {
            $tabs[$key] = [$label, (int) ($counts[$key] ?? 0)];
        }

        return $tabs;
    }

    protected function redirectParams(Model $item): array
    {
        return ['jenis' => $item->type];
    }

    protected function columns(): array
    {
        return [
            ['name' => 'type', 'label' => 'Jenis', 'type' => 'map', 'options' => Activity::TYPES],
            ['name' => 'name', 'label' => 'Judul'],
            ['name' => 'sort_order', 'label' => 'Urutan'],
            ['name' => 'is_active', 'label' => 'Tampil', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'type', 'label' => 'Jenis', 'type' => 'select', 'options' => Activity::TYPES, 'rules' => 'required|in:' . implode(',', array_keys(Activity::TYPES))],
            ['name' => 'name', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:1500', 'show_for' => ['ekstrakurikuler', 'organisasi', 'budaya', 'keunggulan'], 'help' => 'Kegiatan akademik/nonakademik cukup judul saja'],
            ['name' => 'icon', 'label' => 'Ikon (khusus "Mengapa Memilih Kami")', 'type' => 'text', 'rules' => 'nullable|string|max:60', 'help' => 'Nama ikon Bootstrap Icons, contoh: bi-tools, bi-people, bi-building, bi-briefcase (lihat icons.getbootstrap.com)', 'col' => 6, 'show_for' => ['keunggulan']],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
        ];
    }
}
