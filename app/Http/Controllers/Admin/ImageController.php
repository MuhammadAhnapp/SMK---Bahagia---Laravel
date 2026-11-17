<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Major;
use App\Models\News;
use App\Models\Staff;
use App\Support\Uploads;

/** Menghapus foto saja (data tetap ada) pada modul yang fotonya opsional. */
class ImageController extends Controller
{
    protected array $map = [
        'majors' => [Major::class, ['image']],
        'facilities' => [Facility::class, ['image']],
        'news' => [News::class, ['image']],
        'staff' => [Staff::class, ['photo']],
    ];

    public function destroy(string $resource, int $id, string $field)
    {
        abort_unless(isset($this->map[$resource]) && in_array($field, $this->map[$resource][1], true), 404);

        $item = $this->map[$resource][0]::findOrFail($id);
        Uploads::delete($item->{$field});
        $item->update([$field => null]);

        return back()->with('success', 'Foto dihapus.');
    }
}
