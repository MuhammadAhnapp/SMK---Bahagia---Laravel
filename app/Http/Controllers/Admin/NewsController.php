<?php

namespace App\Http\Controllers\Admin;

use App\Models\News;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsController extends CrudController
{
    protected string $model = News::class;
    protected string $route = 'admin.news';
    protected string $title = 'Berita & Pengumuman';
    protected string $singular = 'berita';
    protected string $uploadDir = 'berita';

    protected function query()
    {
        return News::query()->orderByDesc('published_at')->orderByDesc('id');
    }

    protected function columns(): array
    {
        return [
            ['name' => 'image', 'label' => 'Foto', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Judul'],
            ['name' => 'category', 'label' => 'Kategori'],
            ['name' => 'published_at', 'label' => 'Tanggal terbit', 'type' => 'date'],
            ['name' => 'is_published', 'label' => 'Terbit', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:200'],
            ['name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'options' => array_combine(News::CATEGORIES, News::CATEGORIES), 'rules' => 'required|in:' . implode(',', News::CATEGORIES), 'col' => 6],
            ['name' => 'published_at', 'label' => 'Tanggal terbit', 'type' => 'datetime', 'rules' => 'nullable|date', 'col' => 6, 'default_now' => true, 'help' => 'Berita dengan tanggal di masa depan baru tampil setelah tanggalnya tiba'],
            ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rules' => 'nullable|string|max:300', 'help' => 'Tampil pada kartu daftar berita (maks. 300 karakter)'],
            ['name' => 'content', 'label' => 'Isi berita', 'type' => 'textarea', 'rows' => 10, 'rules' => 'nullable|string|max:20000'],
            ['name' => 'image', 'label' => 'Foto berita', 'type' => 'image', 'help' => 'JPG/PNG/WEBP, maksimal 4 MB'],
            ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function prepare(array $data, ?Model $item): array
    {
        $data['published_at'] = $data['published_at'] ?? now();

        if (!$item) {
            // slug dibuat sekali saat berita dibuat agar tautan tidak berubah
            $base = Str::slug($data['title']) ?: 'berita';
            $slug = $base;
            $i = 2;
            while (News::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        return $data;
    }
}
