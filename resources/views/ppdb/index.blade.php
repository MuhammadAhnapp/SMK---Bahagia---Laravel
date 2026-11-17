@extends('layouts.public')

@section('title', 'PPDB')
@section('description', 'Penerimaan Peserta Didik Baru ' . $setting('school_name') . ' tahun ajaran ' . $setting('ppdb_year'))

@section('content')
  {{-- ========== HERO ========== --}}
  <section class="hero">
    <div class="container">
      <span class="badge badge-gold mb-3">Tahun Ajaran {{ $setting('ppdb_year') }}</span>
      <h1>Penerimaan Peserta Didik Baru (PPDB)</h1>
      <p class="lead">
        {{ $setting('school_name') }} membuka pendaftaran siswa baru. Isi formulir secara online, unggah berkas, dan cetak lembar daftar ulang Anda.
      </p>
      <div class="d-flex flex-wrap gap-2">
        @if ($open)<a href="#daftar" class="btn btn-gold btn-lg">Daftar Sekarang</a>@endif
        <a href="{{ route('ppdb.status') }}" class="btn btn-outline-light btn-lg">Cek Status Pendaftaran</a>
      </div>
    </div>
  </section>

  {{-- ========== PERSYARATAN ========== --}}
  <section class="section" id="informasi">
    <div class="container">
      <div class="sec-head"><h2>Persyaratan Pendaftaran</h2></div>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card h-100"><div class="card-body">
            <h3 class="h5">Syarat umum</h3>
            <ul class="mb-0">@foreach (\App\Models\Setting::lines('ppdb_requirements') as $l)<li>{{ $l }}</li>@endforeach</ul>
          </div></div>
        </div>
        <div class="col-lg-6">
          <div class="card h-100"><div class="card-body">
            <h3 class="h5">Berkas yang di-upload</h3>
            <ul class="mb-0">@foreach (\App\Models\Setting::lines('ppdb_documents') as $l)<li>{{ $l }}</li>@endforeach</ul>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  {{-- ========== GELOMBANG ========== --}}
  <section class="section bg-soft" id="gelombang">
    <div class="container">
      <div class="sec-head">
        <h2>Gelombang Pendaftaran</h2>
        <p class="sec-sub">Biaya sesuai brosur. Jalur PSG (Program Sekolah Gratis) tidak dikenai biaya.</p>
      </div>
      <div class="row g-3">
        @forelse ($waves as $w)
          @php $now = $wave && $wave->id === $w->id; @endphp
          <div class="col-md-4">
            <div class="card gelombang h-100 {{ $now ? 'gel-aktif' : '' }}">
              <div class="card-body">
                @if ($now)<span class="badge bg-success mb-2">Sedang dibuka</span>@endif
                <h3 class="h5">{{ $w->name }}</h3>
                <p class="mb-1">{{ $w->period_label ?: $w->start_date->translatedFormat('d M Y') . ' - ' . $w->end_date->translatedFormat('d M Y') }}</p>
                <p class="gel-harga mb-0">{{ $w->fee_label }}</p>
              </div>
            </div>
          </div>
        @empty
          <p class="text-muted">Informasi gelombang akan segera diumumkan.</p>
        @endforelse
      </div>
    </div>
  </section>

  {{-- ========== ALUR ========== --}}
  <section class="section">
    <div class="container">
      <div class="sec-head"><h2>Alur Pendaftaran</h2></div>
      <ol class="steps">
        <li class="step"><h3 class="h6 mb-1">Isi formulir</h3><p class="mb-0 small">Lengkapi data pribadi, pendidikan, dan orang tua/wali.</p></li>
        <li class="step"><h3 class="h6 mb-1">Unggah berkas</h3><p class="mb-0 small">Lampirkan pas foto dan berkas persyaratan sesuai kategori pendaftar.</p></li>
        <li class="step"><h3 class="h6 mb-1">Cetak lembar daftar ulang</h3><p class="mb-0 small">Lembar tercetak otomatis setelah pendaftaran selesai. Bawa ke sekolah.</p></li>
        <li class="step"><h3 class="h6 mb-1">Verifikasi</h3><p class="mb-0 small">Panitia memeriksa data dan berkas. Pantau lewat menu Cek Status.</p></li>
        <li class="step"><h3 class="h6 mb-1">Pengumuman</h3><p class="mb-0 small">Hasil seleksi diumumkan sesuai informasi dari panitia.</p></li>
      </ol>
    </div>
  </section>

  {{-- ========== PROGRAM KEAHLIAN ========== --}}
  <section class="section bg-soft" id="jurusan-ppdb">
    <div class="container">
      <div class="sec-head">
        <h2>Program Keahlian Tersedia</h2>
        <p class="sec-sub">Kuota tiap jurusan tercantum pada kartu di bawah.</p>
      </div>
      @php $psgMajors = $majors->where('psg_available', true); $nonMajors = $majors->where('psg_available', false); @endphp

      @if ($psgMajors->count())
        <div class="jalur-box jalur-psg mb-4">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <h3 class="h4 mb-0">Jalur PSG</h3><span class="badge bg-success">Gratis</span>
          </div>
          <p class="mb-1"><strong>PSG = Program Sekolah Gratis.</strong> Syarat PSG: <strong>NIK Banten</strong>. Pendaftar NIK Banten tetap boleh memilih jalur Non-PSG.</p>
          <div class="row g-3 mt-1">
            @foreach ($psgMajors as $m)
              <div class="col-md-6"><div class="card h-100"><div class="card-body">
                <h4 class="h5">{{ $m->name }}</h4>
                <p class="small mb-1">Kuota: {{ $m->quota }} siswa</p>
              </div></div></div>
            @endforeach
          </div>
        </div>
      @endif

      <div class="jalur-box jalur-nonpsg">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
          <h3 class="h4 mb-0">Jalur Non-PSG</h3><span class="badge badge-gold">Berbayar</span>
        </div>
        <p class="mb-1">Jalur Non-PSG terbuka untuk semua pendaftar. Pendaftar NIK non-Banten hanya dapat memilih jalur ini. Biaya sesuai gelombang pendaftaran.</p>
        <div class="row g-3 mt-1">
          @foreach ($nonMajors as $m)
            <div class="col-md-6"><div class="card h-100"><div class="card-body">
              <h4 class="h5">{{ $m->name }}</h4>
              <p class="small mb-1">Kuota: {{ $m->quota }} siswa</p>
              <p class="small mb-0">Jurusan ini <strong>selalu Non-PSG</strong>. Walaupun NIK Banten, pendaftar tetap membayar.</p>
            </div></div></div>
          @endforeach
          @if ($psgMajors->count())
            <div class="col-md-6"><div class="card h-100"><div class="card-body">
              <h4 class="h5">Jurusan PSG lewat jalur Non-PSG</h4>
              <p class="small mb-0">{{ $psgMajors->pluck('name')->join(', ', ' serta ') }} tetap tersedia bagi pendaftar NIK non-Banten, serta NIK Banten yang memilih jalur Non-PSG (berbayar).</p>
            </div></div></div>
          @endif
        </div>
      </div>
    </div>
  </section>

  {{-- ========== KONTAK PANITIA ========== --}}
  <section class="section">
    <div class="container">
      <div class="sec-head"><h2>Kontak Panitia PPDB</h2></div>
      @php
        $wa = \App\Models\Setting::waLinks('ppdb_contact_wa');
        $mail = $setting('ppdb_contact_email');
      @endphp
      <ul class="list-unstyled mb-0">
        <li class="mb-1"><i class="bi bi-person"></i> {{ $setting('ppdb_contact_name') }}</li>
        <li class="mb-1">
          <i class="bi bi-whatsapp"></i>
          @forelse ($wa as $i => [$label, $url])
            {{ $i ? '&' : '' }} <a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a>
          @empty
            {{ $setting('ppdb_contact_wa') }}
          @endforelse
        </li>
        <li class="mb-1">
          <i class="bi bi-envelope"></i>
          @if (filter_var($mail, FILTER_VALIDATE_EMAIL))<a href="mailto:{{ $mail }}">{{ $mail }}</a>@else{{ $mail }}@endif
        </li>
        <li class="d-flex gap-2"><i class="bi bi-clock mt-1"></i><span>{!! nl2br(e($setting('ppdb_contact_hours'))) !!}</span></li>
      </ul>
    </div>
  </section>

  {{-- ========== FORMULIR ========== --}}
  <section class="section bg-soft" id="daftar">
    <div class="container" style="max-width: 900px">
      <div class="sec-head">
        <h2>Formulir Pendaftaran</h2>
        @if ($open)<p class="sec-sub">Semua kolom wajib diisi, kecuali yang bertanda bintang (*): Email dan SKTM boleh dikosongkan.</p>@endif
      </div>

      @if (session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif

      @if (!$open)
        <div class="alert alert-warning" role="status"><strong>Pendaftaran online sedang ditutup.</strong> Silakan hubungi panitia PPDB untuk informasi lebih lanjut.</div>
      @else
        @if ($errors->any())
          <div class="alert alert-danger" role="alert">
            <strong>Pendaftaran belum terkirim.</strong> Periksa kolom yang berwarna merah di bawah. Berkas yang dipilih sebelumnya perlu dipilih ulang.
          </div>
        @endif

        <form id="formPpdb" method="post" action="{{ route('ppdb.store') }}" enctype="multipart/form-data" novalidate>
          @csrf
          <fieldset class="card mb-4"><div class="card-body p-4">
            <legend class="h5">1. Data Diri Siswa</legend>
            <p class="small text-muted">Isi data sesuai ijazah SMP/MTs atau sederajat.</p>
            <div class="row g-3">
              @include('ppdb.partials.input', ['name' => 'nama', 'label' => 'Nama lengkap (sesuai ijazah)'])
              @include('ppdb.partials.input', ['name' => 'nik', 'label' => 'NIK (16 angka, sesuai Kartu Keluarga)', 'extra' => 'inputmode="numeric" maxlength="16"'])
              @include('ppdb.partials.select', ['name' => 'nik_asal', 'label' => 'Asal NIK', 'options' => ['Banten' => 'NIK Banten', 'Non-Banten' => 'NIK non-Banten'], 'help' => 'Jalur PSG hanya terbuka untuk NIK Banten.'])
              @include('ppdb.partials.input', ['name' => 'tempat_lahir', 'label' => 'Tempat lahir'])
              @include('ppdb.partials.input', ['name' => 'tgl_lahir', 'label' => 'Tanggal lahir', 'type' => 'date'])
              @include('ppdb.partials.select', ['name' => 'jk', 'label' => 'Jenis kelamin', 'options' => ['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']])
              @include('ppdb.partials.select', ['name' => 'agama', 'label' => 'Agama', 'options' => array_combine(\App\Http\Controllers\PpdbController::AGAMA, \App\Http\Controllers\PpdbController::AGAMA)])
              @include('ppdb.partials.input', ['name' => 'alamat', 'label' => 'Alamat lengkap', 'type' => 'textarea', 'col' => 12])
              @include('ppdb.partials.input', ['name' => 'hp', 'label' => 'Nomor Telepon Siswa', 'type' => 'tel', 'extra' => 'inputmode="tel" placeholder="08xxxxxxxxxx"'])
              @include('ppdb.partials.input', ['name' => 'email', 'label' => 'Email (boleh dikosongkan) *', 'type' => 'email', 'optional' => true])
            </div>
          </div></fieldset>

          <fieldset class="card mb-4"><div class="card-body p-4">
            <legend class="h5">2. Sekolah Asal dan Pilihan Jurusan</legend>
            <div class="row g-3">
              @include('ppdb.partials.select', ['name' => 'jenjang', 'label' => 'Jenjang sekolah asal', 'options' => ['SMP' => 'SMP', 'MTs' => 'MTs'], 'col' => 4])
              @include('ppdb.partials.input', ['name' => 'asal_sekolah', 'label' => 'Nama sekolah asal (SMP/MTs)', 'col' => 8])
              @include('ppdb.partials.input', ['name' => 'tahun_lulus', 'label' => 'Tahun lulus', 'type' => 'number', 'col' => 4, 'extra' => 'min="2000"'])
              <div class="col-md-8">
                <label class="form-label" for="jurusan">Jurusan yang dipilih</label>
                <select class="form-select @error('major_id') is-invalid @enderror" id="jurusan" name="major_id" required>
                  <option value="">Pilih...</option>
                  @foreach ($majors as $m)
                    <option value="{{ $m->id }}" data-psg="{{ $m->psg_available ? 1 : 0 }}" @selected((string) old('major_id') === (string) $m->id)>{{ $m->name }}{{ $m->psg_available ? '' : ' (Non-PSG)' }}</option>
                  @endforeach
                </select>
                <div class="invalid-feedback">{{ $errors->first('major_id') }}</div>
              </div>
              @include('ppdb.partials.select', ['name' => 'jalur', 'label' => 'Jalur pendaftaran', 'options' => ['PSG' => 'PSG (gratis)', 'Non-PSG' => 'Non-PSG (berbayar)'], 'col' => 4])
              <div class="col-12">
                <div id="jalurInfo" class="alert alert-secondary mb-0 small" role="status" aria-live="polite">
                  Pilih asal NIK dan jurusan terlebih dahulu. Jalur PSG hanya terbuka untuk NIK Banten.
                </div>
              </div>
            </div>
          </div></fieldset>

          <fieldset class="card mb-4"><div class="card-body p-4">
            <legend class="h5">3. Data Orang Tua / Wali</legend>
            <div class="row g-3">
              @include('ppdb.partials.input', ['name' => 'ortu_nama', 'label' => 'Nama orang tua / wali', 'col' => 4])
              @include('ppdb.partials.input', ['name' => 'ortu_hp', 'label' => 'Nomor WhatsApp orang tua / wali', 'type' => 'tel', 'col' => 4, 'extra' => 'inputmode="tel"'])
              @include('ppdb.partials.input', ['name' => 'ortu_kerja', 'label' => 'Pekerjaan orang tua / wali', 'col' => 4])
            </div>
          </div></fieldset>

          <fieldset class="card mb-4"><div class="card-body p-4">
            <legend class="h5">4. Upload Berkas dan Foto</legend>
            <p class="small text-muted">
              Foto siswa: file JPG atau PNG. Berkas lain: JPG, PNG, atau PDF. Maksimal 2 MB per file.
              Centang pilihan di bawah jika sesuai, agar kolom upload tambahan muncul.
            </p>
            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="yatim" name="yatim" value="1" @checked(old('yatim')) /><label class="form-check-label" for="yatim">Siswa adalah anak yatim</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="pindahan" name="pindahan" value="1" @checked(old('pindahan')) /><label class="form-check-label" for="pindahan">Siswa adalah pindahan dari sekolah lain</label>
              </div>
            </div>
            <div class="row g-3">
              @include('ppdb.partials.file', ['name' => 'foto', 'label' => 'Foto siswa (pas foto)', 'accept' => '.jpg,.jpeg,.png', 'help' => 'File JPG atau PNG, maksimal 2 MB'])
              @include('ppdb.partials.file', ['name' => 'formulir', 'label' => 'Formulir pendaftaran yang sudah diisi', 'help' => 'Isi formulir dari panitia, lalu upload hasil scan atau foto. JPG, PNG, atau PDF, maksimal 2 MB'])
              @include('ppdb.partials.file', ['name' => 'kk', 'label' => 'Kartu Keluarga (KK)'])
              @include('ppdb.partials.file', ['name' => 'akta', 'label' => 'Akta kelahiran'])
              @include('ppdb.partials.file', ['name' => 'ijazah', 'label' => 'Ijazah SMP/MTs atau Surat Keterangan Lulus'])
              @include('ppdb.partials.file', ['name' => 'surat_kematian', 'label' => 'Surat kematian orang tua (hanya untuk anak yatim)', 'doc' => 'yatim'])
              @include('ppdb.partials.file', ['name' => 'mutasi', 'label' => 'Surat pindah / mutasi (hanya untuk siswa pindahan)', 'doc' => 'pindahan'])
              @include('ppdb.partials.file', ['name' => 'skbb', 'label' => 'Surat Keterangan Berkelakuan Baik / SKBB (hanya untuk siswa pindahan)', 'doc' => 'pindahan'])
              @include('ppdb.partials.file', ['name' => 'sktm', 'label' => 'Surat Keterangan Tidak Mampu / SKTM (boleh dikosongkan) *', 'help' => 'JPG, PNG, atau PDF, maksimal 2 MB. Boleh tidak diisi.'])
            </div>
          </div></fieldset>

          <div class="form-check mb-4">
            <input class="form-check-input @error('setuju') is-invalid @enderror" type="checkbox" id="setuju" name="setuju" value="1" required @checked(old('setuju')) />
            <label class="form-check-label" for="setuju">Saya menyatakan bahwa data yang saya isi sudah benar.</label>
            <div class="invalid-feedback">{{ $errors->first('setuju') }}</div>
          </div>
          <div id="formErr" class="alert alert-danger d-none" role="alert">Formulir belum lengkap. Periksa kolom yang berwarna merah.</div>
          <button class="btn btn-gold btn-lg" type="submit">Kirim pendaftaran dan cetak lembar daftar ulang</button>
        </form>
      @endif
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    window.PPDB_CFG = @json(['wave' => $wave ? ['nama' => $wave->name, 'biaya' => $wave->fee_label] : null, 'thisYear' => (int) date('Y')]);
  </script>
  <script src="{{ asset('js/ppdb.js') }}"></script>
@endpush
