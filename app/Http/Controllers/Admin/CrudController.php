<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Dasar CRUD admin yang digerakkan oleh definisi kolom ($columns) dan isian ($fields).
 * Untuk menambah modul baru cukup buat controller turunan, isi metode meta()/fields()/columns(),
 * lalu daftarkan Route::resource di routes/web.php. Tampilan memakai view admin/crud/*.
 */
abstract class CrudController extends Controller
{
    /** Kelas model Eloquent */
    protected string $model;
    /** Awalan nama route, contoh: admin.sliders */
    protected string $route;
    protected string $title;
    protected string $singular;
    protected string $uploadDir = 'misc';
    protected string $hint = '';

    abstract protected function columns(): array;

    abstract protected function fields(): array;

    protected function query()
    {
        return $this->model::query()->orderBy('sort_order')->orderBy('id');
    }

    /** Kesempatan mengubah data sebelum disimpan (misal membuat slug). */
    protected function prepare(array $data, ?Model $item): array
    {
        return $data;
    }

    protected function meta(): array
    {
        return [
            'title' => $this->title,
            'singular' => $this->singular,
            'route' => $this->route,
            'columns' => $this->columns(),
            'fields' => $this->fields(),
            'hint' => $this->hint,
            'tabs' => $this->tabs(),
            'tab_param' => 'jenis',
            'active_tab' => request()->query('jenis'),
        ];
    }

    /** Tab penyaring di halaman daftar (opsional): [kunci => [label, jumlah]]. */
    protected function tabs(): array
    {
        return [];
    }

    /** Parameter URL saat kembali ke daftar setelah simpan/hapus (misal tetap di tab yang sama). */
    protected function redirectParams(Model $item): array
    {
        return [];
    }

    public function index()
    {
        return view('admin.crud.index', ['crud' => $this->meta(), 'items' => $this->query()->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.crud.form', ['crud' => $this->meta(), 'item' => null]);
    }

    public function store(Request $request)
    {
        $item = $this->model::create($this->collect($request, null));

        return redirect()->route($this->route . '.index', $this->redirectParams($item))->with('success', ucfirst($this->singular) . ' berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.crud.form', ['crud' => $this->meta(), 'item' => $this->model::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $item = $this->model::findOrFail($id);
        $item->update($this->collect($request, $item));

        return redirect()->route($this->route . '.index', $this->redirectParams($item))->with('success', ucfirst($this->singular) . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = $this->model::findOrFail($id);
        foreach ($this->fields() as $f) {
            if ($f['type'] === 'image') {
                Uploads::delete($item->{$f['name']});
            }
        }
        $params = $this->redirectParams($item);
        $item->delete();

        return redirect()->route($this->route . '.index', $params)->with('success', ucfirst($this->singular) . ' berhasil dihapus.');
    }

    /** Validasi + olah unggahan berdasarkan definisi $fields. */
    protected function collect(Request $request, ?Model $item): array
    {
        $rules = [];
        $labels = [];
        foreach ($this->fields() as $f) {
            $name = $f['name'];
            $labels[$name] = strtolower($f['label']);
            if ($f['type'] === 'money') {
                // "3.200.000" atau "Rp 3.200.000" -> 3200000
                $request->merge([$name => preg_replace('/\D/', '', (string) $request->input($name))]);
            }
            if ($f['type'] === 'checkbox') {
                continue;
            }
            if ($f['type'] === 'image') {
                $need = !empty($f['required']) && !$item ? 'required' : 'nullable';
                $rules[$name] = $need . '|image|mimes:jpg,jpeg,png,webp|max:4096';
                continue;
            }
            $rules[$name] = $f['rules'] ?? 'nullable';
        }

        $data = $request->validate($rules, [], $labels);

        foreach ($this->fields() as $f) {
            $name = $f['name'];
            switch ($f['type']) {
                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'image':
                    unset($data[$name]);
                    if ($request->hasFile($name)) {
                        $path = Uploads::save($request->file($name), $this->uploadDir);
                        if ($item) {
                            Uploads::delete($item->{$name});
                        }
                        $data[$name] = $path;
                    }
                    break;
                case 'number':
                case 'money':
                    $data[$name] = $data[$name] ?? ($f['default'] ?? 0);
                    break;
            }
        }

        return $this->prepare($data, $item);
    }
}
