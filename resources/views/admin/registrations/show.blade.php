@extends('layouts.admin')

@section('title', $r->reg_number)

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">{{ $r->reg_number }} - {{ $r->nama }}</h1>
    <a class="btn btn-light" href="{{ route('admin.registrations.index') }}">&larr; Kembali</a>
  </div>

  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card mb-3"><div class="card-body">
        <h2 class="h6">Data pendaftar</h2>
        @php
          $rows = [
            'Nama lengkap' => $r->nama, 'NIK' => $r->nik, 'Asal NIK' => $r->nik_asal,
            'Tempat, tanggal lahir' => $r->tempat_lahir . ', ' . $r->tgl_lahir->translatedFormat('d F Y'),
            'Jenis kelamin' => $r->jk, 'Agama' => $r->agama, 'Alamat' => $r->alamat, 'Telepon siswa' => $r->hp, 'Email' => $r->email ?: '-',
            'Jenjang sekolah asal' => $r->jenjang, 'Nama sekolah asal' => $r->asal_sekolah, 'Tahun lulus' => $r->tahun_lulus,
            'Jurusan' => $r->jurusan_nama, 'Jalur' => $r->jalur, 'Gelombang' => $r->wave_name,
            'Biaya' => $r->jalur === 'PSG' ? 'Gratis (PSG)' : ($r->biaya ? 'Rp ' . number_format($r->biaya, 0, ',', '.') : '-'),
            'Orang tua/wali' => $r->ortu_nama, 'WA orang tua/wali' => $r->ortu_hp, 'Pekerjaan orang tua/wali' => $r->ortu_kerja,
            'Anak yatim' => $r->yatim ? 'Ya' : 'Tidak', 'Siswa pindahan' => $r->pindahan ? 'Ya' : 'Tidak',
            'Tanggal daftar' => $r->created_at->translatedFormat('d F Y, H:i'),
          ];
        @endphp
        <dl class="row mb-0">
          @foreach ($rows as $k => $v)
            <dt class="col-sm-4">{{ $k }}</dt><dd class="col-sm-8">{{ $v }}</dd>
          @endforeach
        </dl>
      </div></div>

      <div class="card"><div class="card-body">
        <h2 class="h6">Dokumen yang diunggah</h2>
        <ul class="mb-0">
          @forelse ($r->documents as $d)
            <li>
              {{ $d->label }}: <a href="{{ route('admin.registrations.document', $d) }}" target="_blank" rel="noopener">{{ $d->original_name }}</a>
              <span class="text-muted small">({{ round($d->size / 1024) }} KB)</span>
            </li>
          @empty
            <li class="text-muted">Tidak ada dokumen.</li>
          @endforelse
        </ul>
      </div></div>
    </div>

    <div class="col-lg-4">
      <div class="card mb-3"><div class="card-body">
        <h2 class="h6">Verifikasi</h2>
        <p class="mb-2">Status saat ini: <span class="badge bg-{{ $r->badge }}">{{ $r->status }}</span></p>
        <form method="post" action="{{ route('admin.registrations.update', $r) }}">
          @csrf @method('PUT')
          <label class="form-label" for="status">Ubah status</label>
          <select class="form-select mb-3" id="status" name="status">
            @foreach (\App\Models\Registration::STATUSES as $s)<option @selected($r->status === $s)>{{ $s }}</option>@endforeach
          </select>
          <label class="form-label" for="admin_note">Catatan panitia (internal)</label>
          <textarea class="form-control mb-3" id="admin_note" name="admin_note" rows="3">{{ old('admin_note', $r->admin_note) }}</textarea>
          <button class="btn btn-navy w-100" type="submit">Simpan status</button>
        </form>
      </div></div>

      <div class="card border-danger"><div class="card-body">
        <h2 class="h6 text-danger">Hapus data</h2>
        <p class="small text-muted">Data pendaftar beserta seluruh berkasnya akan dihapus permanen.</p>
        <form method="post" action="{{ route('admin.registrations.destroy', $r) }}" onsubmit="return confirm('Hapus data {{ $r->reg_number }} ({{ addslashes($r->nama) }})? Tindakan ini tidak dapat dibatalkan.')">
          @csrf @method('DELETE')
          <button class="btn btn-outline-danger w-100" type="submit">Hapus data pendaftar</button>
        </form>
      </div></div>
    </div>
  </div>
@endsection
