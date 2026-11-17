<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Uploads;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private function tab(Request $request): string
    {
        $t = (string) $request->input('tab', $request->query('tab', 'beranda'));

        return isset(Setting::TABS[$t]) ? $t : 'beranda';
    }

    public function edit(Request $request)
    {
        $tab = $this->tab($request);

        return view('admin.settings.edit', [
            'tab' => $tab,
            'values' => array_filter(Setting::all_map(), fn ($v) => $v !== null && $v !== '') + Setting::DEFAULTS,
        ]);
    }

    public function update(Request $request)
    {
        $tab = $this->tab($request);
        $keys = Setting::tabKeys($tab);

        $rules = [];
        foreach ($keys as $key) {
            $rules[$key] = match (Setting::FIELDS[$key][1]) {
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                'textarea' => ['nullable', 'string', 'max:5000'],
                'checkbox' => ['nullable'],
                default => ['nullable', 'string', 'max:255'],
            };
        }
        $request->validate($rules);

        // Hanya kolom pada tab yang sedang dibuka yang disimpan; kolom yang sama di tab lain ikut berubah
        // karena nilainya memang satu (tersimpan per key).
        foreach ($keys as $key) {
            $type = Setting::FIELDS[$key][1];
            if ($type === 'image') {
                if ($request->hasFile($key)) {
                    Uploads::delete(Setting::get($key));
                    Setting::put($key, Uploads::save($request->file($key), 'umum'));
                }
            } elseif ($type === 'checkbox') {
                Setting::put($key, $request->boolean($key) ? '1' : '0');
            } elseif ($key === 'school_maps') {
                Setting::put($key, Setting::cleanMapsInput($request->input($key)));
            } else {
                Setting::put($key, $request->input($key));
            }
        }

        return redirect()->route('admin.settings.edit', ['tab' => $tab])
            ->with('success', 'Tersimpan: ' . Setting::TABS[$tab][0] . '. Perubahan langsung tampil di website.');
    }

    /** Hapus foto pada pengaturan (hanya kolom bertipe image). */
    public function removeImage(Request $request, string $key)
    {
        abort_unless((Setting::FIELDS[$key][1] ?? null) === 'image', 404);

        Uploads::delete(Setting::get($key));
        Setting::put($key, null);

        return redirect()->route('admin.settings.edit', ['tab' => $this->tab($request)])->with('success', 'Foto dihapus.');
    }
}
