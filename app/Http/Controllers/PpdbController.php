<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PpdbController extends Controller
{
    public const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

    protected function isOpen(): bool
    {
        return Setting::get('ppdb_open', '1') !== '0';
    }

    public function index()
    {
        return view('ppdb.index', [
            'majors' => Major::active()->get(),
            'waves' => RegistrationWave::where('is_active', true)->orderBy('start_date')->get(),
            'wave' => RegistrationWave::current(),
            'open' => $this->isOpen(),
        ]);
    }

    public function store(Request $request)
    {
        if (!$this->isOpen()) {
            return redirect()->route('ppdb')->with('error', 'Mohon maaf, pendaftaran online sedang ditutup.');
        }

        $fileRule = fn (bool $required) => [$required ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'];
        $yatim = $request->boolean('yatim');
        $pindahan = $request->boolean('pindahan');
        $phone = 'regex:/^(08|628)\d{8,12}$/';

        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:100', "regex:/^[A-Za-z .,'-]+$/"],
            'nik' => ['required', 'digits:16', 'unique:registrations,nik'],
            'nik_asal' => ['required', Rule::in(['Banten', 'Non-Banten'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:-12 years', 'after_or_equal:-25 years'],
            'jk' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'agama' => ['required', Rule::in(self::AGAMA)],
            'alamat' => ['required', 'string', 'min:10', 'max:500'],
            'hp' => ['required', $phone],
            'email' => ['nullable', 'email', 'max:150'],
            'jenjang' => ['required', Rule::in(['SMP', 'MTs'])],
            'asal_sekolah' => ['required', 'string', 'max:150'],
            'tahun_lulus' => ['required', 'integer', 'between:2000,' . (date('Y') + 1)],
            'major_id' => ['required', Rule::exists('majors', 'id')->where('is_active', true)],
            'jalur' => ['required', Rule::in(['PSG', 'Non-PSG'])],
            'ortu_nama' => ['required', 'string', 'min:3', 'max:100'],
            'ortu_hp' => ['required', $phone],
            'ortu_kerja' => ['required', 'string', 'max:100'],
            'setuju' => ['accepted'],
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'formulir' => $fileRule(true),
            'kk' => $fileRule(true),
            'akta' => $fileRule(true),
            'ijazah' => $fileRule(true),
            'surat_kematian' => $fileRule($yatim),
            'mutasi' => $fileRule($pindahan),
            'skbb' => $fileRule($pindahan),
            'sktm' => $fileRule(false),
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'nama.min' => 'Nama lengkap wajib diisi (minimal 3 huruf).',
            'nama.regex' => 'Nama hanya boleh berisi huruf.',
            'nik.digits' => 'NIK harus 16 angka, tanpa spasi atau tanda baca.',
            'nik.unique' => 'NIK ini sudah terdaftar. Gunakan menu Cek Status untuk melihat pendaftaran Anda.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak sesuai (usia harus 12-25 tahun).',
            'tgl_lahir.after_or_equal' => 'Tanggal lahir tidak sesuai (usia harus 12-25 tahun).',
            'alamat.min' => 'Alamat lengkap wajib diisi (minimal 10 karakter).',
            'hp.regex' => 'Nomor telepon harus diawali 08 atau 628, berisi 10-14 angka.',
            'ortu_hp.regex' => 'Nomor WhatsApp harus diawali 08 atau 628, berisi 10-14 angka.',
            'email.email' => 'Format email belum benar, contoh: nama@email.com.',
            'tahun_lulus.between' => 'Tahun lulus tidak valid.',
            'setuju.accepted' => 'Centang pernyataan ini untuk melanjutkan.',
            '*.mimes' => 'Format file tidak sesuai (JPG, PNG, atau PDF; foto hanya JPG/PNG).',
            '*.max' => 'Ukuran file terlalu besar. Maksimal 2 MB.',
            '*.uploaded' => 'File gagal diunggah. Periksa ukuran (maks. 2 MB) lalu coba lagi.',
        ]);

        // Aturan jalur dicek di server (frontend hanya membantu): PSG hanya NIK Banten & jurusan yang membolehkan PSG
        $major = Major::active()->findOrFail($data['major_id']);
        if ($data['jalur'] === 'PSG' && !($data['nik_asal'] === 'Banten' && $major->psg_available)) {
            throw ValidationException::withMessages([
                'jalur' => 'Jalur PSG hanya untuk NIK Banten dan jurusan yang membuka jalur PSG.',
            ]);
        }

        $wave = RegistrationWave::current();

        $make = function () use ($request, $data, $major, $wave, $yatim, $pindahan) {
          return DB::transaction(function () use ($request, $data, $major, $wave, $yatim, $pindahan) {
            $reg = Registration::create([
                'reg_number' => 'TMP-' . Str::random(12),
                'public_token' => Str::random(40),
                'nama' => $data['nama'],
                'nik' => $data['nik'],
                'nik_asal' => $data['nik_asal'],
                'tempat_lahir' => $data['tempat_lahir'],
                'tgl_lahir' => $data['tgl_lahir'],
                'jk' => $data['jk'],
                'agama' => $data['agama'],
                'alamat' => $data['alamat'],
                'hp' => $data['hp'],
                'email' => $data['email'] ?? null,
                'jenjang' => $data['jenjang'],
                'asal_sekolah' => $data['asal_sekolah'],
                'tahun_lulus' => $data['tahun_lulus'],
                'major_id' => $major->id,
                'jurusan_nama' => $major->name,
                'jalur' => $data['jalur'],
                'wave_name' => $wave ? $wave->name . ($wave->period_label ? ' (' . $wave->period_label . ')' : '') : 'Di luar masa gelombang',
                'biaya' => ($data['jalur'] === 'Non-PSG' && $wave) ? $wave->fee : null,
                'ortu_nama' => $data['ortu_nama'],
                'ortu_hp' => $data['ortu_hp'],
                'ortu_kerja' => $data['ortu_kerja'],
                'yatim' => $yatim,
                'pindahan' => $pindahan,
                'status' => Registration::STATUSES[0],
            ]);
            // Nomor pendaftaran urut per tahun: PPDB-2027/2028-0001, 0002, ... (tahun ajaran baru mulai dari 0001 lagi)
            $reg->update(['reg_number' => $this->nextRegNumber()]);

            foreach (array_keys(Registration::DOC_LABELS) as $type) {
                if ($request->hasFile($type)) {
                    $file = $request->file($type);
                    $reg->documents()->create([
                        'type' => $type,
                        'path' => $file->store('ppdb/' . $reg->id, 'local'),
                        'original_name' => Str::limit($file->getClientOriginalName(), 150, ''),
                        'mime' => $file->getMimeType() ?: 'application/octet-stream',
                        'size' => $file->getSize(),
                    ]);
                }
            }

            return $reg;
          });
        };

        // Jika dua orang mendaftar di detik yang sama dan mendapat nomor kembar, ulangi (nomor unik dijaga database)
        for ($try = 1; ; $try++) {
            try {
                $registration = $make();
                break;
            } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                if ($try >= 3) {
                    throw $e;
                }
            }
        }

        return redirect()->route('ppdb.receipt', $registration->public_token)->with('print', true);
    }

    /** Nomor berikutnya untuk tahun berjalan: cari nomor terakhir di tahun itu lalu tambah 1. */
    private function nextRegNumber(): string
    {
        $year = \App\Models\Setting::regYear();
        $prefix = "PPDB-{$year}-";
        $last = Registration::where('reg_number', 'like', $prefix . '%')
            ->orderByRaw('LENGTH(reg_number) DESC')->orderByDesc('reg_number')
            ->lockForUpdate()->value('reg_number');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function receipt(string $token)
    {
        $r = Registration::with('documents')->where('public_token', $token)->firstOrFail();

        return view('ppdb.receipt', ['r' => $r, 'hasPhoto' => $r->documents->contains('type', 'foto')]);
    }

    /** Foto siswa untuk lembar cetak (hanya lewat token rahasia milik pendaftar). */
    public function photo(string $token)
    {
        $r = Registration::where('public_token', $token)->firstOrFail();
        $doc = $r->documents()->where('type', 'foto')->firstOrFail();
        $path = Storage::disk('local')->path($doc->path);
        abort_unless(is_file($path), 404);

        return response()->file($path, ['Content-Type' => $doc->mime, 'X-Content-Type-Options' => 'nosniff']);
    }

    public function status()
    {
        return view('ppdb.status', ['result' => null]);
    }

    public function checkStatus(Request $request)
    {
        $data = $request->validate([
            'reg_number' => ['required', 'string', 'max:40'],
            'tgl_lahir' => ['required', 'date'],
        ], [
            'reg_number.required' => 'Nomor pendaftaran wajib diisi.',
            'tgl_lahir.required' => 'Tanggal lahir wajib diisi.',
        ]);

        $r = Registration::where('reg_number', strtoupper(trim($data['reg_number'])))
            ->whereDate('tgl_lahir', $data['tgl_lahir'])->first();

        return view('ppdb.status', ['result' => $r, 'searched' => true]);
    }
}
