<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\RegistrationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    /** Query dengan filter pencarian, jurusan, status, jalur (dipakai daftar & ekspor). */
    protected function filtered(Request $request)
    {
        $q = Registration::query()->latest('id');

        if ($s = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('nama', 'like', "%{$s}%")
                ->orWhere('reg_number', 'like', "%{$s}%")
                ->orWhere('nik', 'like', "%{$s}%")
                ->orWhere('asal_sekolah', 'like', "%{$s}%"));
        }
        if ($request->filled('jurusan')) {
            $q->where('major_id', $request->query('jurusan'));
        }
        if ($request->filled('status')) {
            $q->where('status', $request->query('status'));
        }
        if ($request->filled('jalur')) {
            $q->where('jalur', $request->query('jalur'));
        }

        return $q;
    }

    public function index(Request $request)
    {
        return view('admin.registrations.index', [
            'items' => $this->filtered($request)->paginate(20)->withQueryString(),
            'majors' => \App\Models\Major::orderBy('sort_order')->get(),
        ]);
    }

    public function show(Registration $registration)
    {
        $registration->load('documents');

        return view('admin.registrations.show', ['r' => $registration]);
    }

    public function update(Request $request, Registration $registration)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Registration::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $registration->update($data);

        return redirect()->route('admin.registrations.show', $registration)->with('success', 'Status pendaftaran diperbarui.');
    }

    public function destroy(Registration $registration)
    {
        Storage::disk('local')->deleteDirectory('ppdb/' . $registration->id);
        $registration->delete(); // dokumen ikut terhapus (cascade)

        return redirect()->route('admin.registrations.index')->with('success', 'Data pendaftar dihapus.');
    }

    /** Menampilkan berkas pendaftar (disimpan di storage privat, hanya bisa dibuka admin). */
    public function document(RegistrationDocument $document)
    {
        $path = Storage::disk('local')->path($document->path);
        abort_unless(is_file($path), 404, 'Berkas tidak ditemukan.');

        return response()->file($path, [
            'Content-Type' => $document->mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Ekspor ke Excel (.xlsx): kolom sudah lebar, judul tebal, NIK/telepon tampil utuh. */
    public function export(Request $request)
    {
        $rows = $this->filtered($request)->reorder('id')->get();
        $head = ['No. Pendaftaran', 'Tanggal Daftar', 'Status', 'Nama', 'NIK', 'Asal NIK', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin',
            'Agama', 'Alamat', 'Telepon Siswa', 'Email', 'Jenjang', 'Sekolah Asal', 'Tahun Lulus', 'Jurusan', 'Jalur', 'Gelombang',
            'Biaya (Rp)', 'Orang Tua/Wali', 'WA Orang Tua', 'Pekerjaan Orang Tua', 'Yatim', 'Pindahan', 'Catatan Admin'];
        $widths = [18, 17, 14, 26, 20, 14, 16, 14, 14, 11, 40, 16, 26, 9, 28, 11, 34, 9, 30, 13, 24, 16, 20, 8, 10, 30];

        $data = [];
        foreach ($rows as $r) {
            $data[] = [
                $r->reg_number, $r->created_at->format('d-m-Y H:i'), $r->status, $r->nama, $r->nik, $r->nik_asal,
                $r->tempat_lahir, $r->tgl_lahir->format('d-m-Y'), $r->jk, $r->agama, $r->alamat, $r->hp,
                $r->email, $r->jenjang, $r->asal_sekolah, (string) $r->tahun_lulus, $r->jurusan_nama, $r->jalur, $r->wave_name,
                $r->biaya ? (int) $r->biaya : null, $r->ortu_nama, $r->ortu_hp, $r->ortu_kerja, $r->yatim ? 'Ya' : 'Tidak',
                $r->pindahan ? 'Ya' : 'Tidak', $r->admin_note,
            ];
        }

        $xlsx = \App\Support\SimpleXlsx::build('Pendaftar PPDB', $head, $data, $widths);

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="pendaftar-ppdb-' . now()->format('Ymd-His') . '.xlsx"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
