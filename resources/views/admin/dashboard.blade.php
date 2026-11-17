@extends('layouts.admin')

@section('title', 'Dashboard')

@push('head')
  <style>
    .dash-hello { background: linear-gradient(120deg, var(--navy), #164a9a); color: #fff; border-radius: 1rem; padding: 1.5rem 1.75rem; }
    .dash-hello h1 { color: #fff; font-size: 1.5rem; margin: 0 0 .25rem; }
    .dash-hello p { margin: 0; color: #dbe4f5; }
    .dash-hello .btn { white-space: nowrap; }
    .todo { border-left: 5px solid var(--gold); }
    .todo.ok { border-left-color: #198754; }
    .todo li { display: flex; align-items: center; gap: .75rem; padding: .55rem 0; border-bottom: 1px solid #eef1f6; }
    .todo li:last-child { border-bottom: 0; }
    .todo .ico { width: 36px; height: 36px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; flex: none; font-size: 1.05rem; }
    .dstat { display: block; text-decoration: none; color: inherit; background: #fff; border: 1px solid #e5e9f0; border-radius: .9rem; padding: 1rem 1.1rem; height: 100%; transition: transform .2s, box-shadow .2s; }
    .dstat:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(11,42,91,.12); color: inherit; }
    .dstat .num { font-family: 'Poppins', sans-serif; font-size: 1.9rem; font-weight: 700; color: var(--navy); line-height: 1.1; }
    .dstat .lbl { font-size: .85rem; color: #4b5563; }
    .dstat .ic { width: 40px; height: 40px; border-radius: .7rem; display: inline-flex; align-items: center; justify-content: center; font-size: 1.2rem; float: right; }
    .tile { display: flex; gap: .85rem; align-items: flex-start; text-decoration: none; color: inherit; background: #fff; border: 1px solid #e5e9f0; border-radius: .9rem; padding: .95rem 1rem; height: 100%; transition: transform .2s, box-shadow .2s, border-color .2s; }
    .tile:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(11,42,91,.12); border-color: var(--gold); color: inherit; }
    .tile .ic { width: 44px; height: 44px; flex: none; border-radius: .75rem; background: var(--navy); color: var(--gold); display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem; }
    .tile strong { display: block; color: var(--navy); }
    .tile small { color: #6b7280; display: block; line-height: 1.3; }
    .tile .cnt { font-size: .72rem; }
    .dash-sec { font-family: 'Poppins', sans-serif; font-size: 1rem; color: var(--navy); margin: 1.75rem 0 .75rem; display: flex; align-items: center; gap: .5rem; }
    .dash-sec small { font-family: 'Inter', sans-serif; color: #6b7280; font-weight: 400; font-size: .85rem; }
    .howto ol { padding-left: 1.2rem; margin: 0; }
    .howto li { margin-bottom: .4rem; }
  </style>
@endpush

@section('content')
  @if ($defaultPassword)
    <div class="alert alert-warning" role="alert">
      <strong>Keamanan:</strong> Anda masih memakai password bawaan. Segera ganti di menu <a href="{{ route('admin.account.edit') }}">Akun</a> (klik nama Anda di kanan atas).
    </div>
  @endif

  {{-- ===== Sapaan ===== --}}
  <div class="dash-hello d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Halo, {{ auth()->user()->name }}</h1>
      <p>{{ now()->translatedFormat('l, d F Y') }} &middot; Dari sini Anda mengelola isi website dan pendaftaran siswa baru (PPDB).</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-gold" href="{{ route('admin.registrations.index') }}"><i class="bi bi-people"></i> Lihat pendaftar</a>
      <a class="btn btn-light" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Lihat website</a>
    </div>
  </div>

  {{-- ===== Perlu ditindaklanjuti ===== --}}
  @php
    $todos = [];
    if ($wait > 0) { $todos[] = ['bi-hourglass-split', 'warning', "<strong>{$wait} pendaftar</strong> menunggu verifikasi. Periksa data dan berkasnya, lalu ubah statusnya.", route('admin.registrations.index', ['status' => 'Menunggu verifikasi']), 'Periksa sekarang']; }
    if ($unread > 0) { $todos[] = ['bi-envelope-exclamation', 'info', "<strong>{$unread} pesan</strong> dari pengunjung belum dibaca.", route('admin.messages.index'), 'Baca pesan']; }
    if (!$ppdbOpen) { $todos[] = ['bi-door-closed', 'danger', 'Pendaftaran online sedang <strong>DITUTUP</strong>. Calon siswa tidak bisa mengisi formulir.', route('admin.settings.edit', ['tab' => 'ppdb']), 'Buka pengaturan PPDB']; }
    if (!$wave) { $todos[] = ['bi-calendar-x', 'secondary', 'Hari ini <strong>tidak ada gelombang</strong> yang berjalan, jadi biaya jalur Non-PSG tidak tercatat. Periksa tanggal gelombang.', route('admin.waves.index'), 'Atur gelombang']; }
  @endphp
  <section class="card todo {{ $todos ? '' : 'ok' }} mt-3" aria-label="Perlu ditindaklanjuti"><div class="card-body">
    <h2 class="h6 mb-2">{{ $todos ? 'Perlu ditindaklanjuti' : 'Semua beres' }}</h2>
    @if ($todos)
      <ul class="list-unstyled mb-0">
        @foreach ($todos as [$icon, $color, $text, $url, $btn])
          <li>
            <span class="ico bg-{{ $color }} bg-opacity-25 text-{{ $color === 'warning' ? 'dark' : $color }}"><i class="bi {{ $icon }}"></i></span>
            <span class="flex-fill">{!! $text !!}</span>
            <a class="btn btn-sm btn-outline-navy" href="{{ $url }}">{{ $btn }}</a>
          </li>
        @endforeach
      </ul>
    @else
      <p class="mb-0 text-muted"><i class="bi bi-check-circle text-success"></i> Tidak ada pendaftar yang menunggu, tidak ada pesan baru, dan PPDB berjalan normal{{ $wave ? ' (' . $wave->name . ' sedang dibuka)' : '' }}.</p>
    @endif
  </div></section>

  {{-- ===== Statistik PPDB ===== --}}
  <h2 class="dash-sec"><i class="bi bi-bar-chart-line"></i> Ringkasan PPDB <small>Klik kotak untuk melihat daftarnya</small></h2>
  <section class="row g-3" aria-label="Ringkasan PPDB">
    <div class="col-6 col-lg"><a class="dstat" href="{{ route('admin.registrations.index') }}"><span class="ic bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></span><div class="num">{{ $total }}</div><div class="lbl">Total pendaftar</div></a></div>
    <div class="col-6 col-lg"><a class="dstat" href="{{ route('admin.registrations.index', ['status' => 'Menunggu verifikasi']) }}"><span class="ic bg-warning bg-opacity-25 text-dark"><i class="bi bi-hourglass-split"></i></span><div class="num">{{ $wait }}</div><div class="lbl">Menunggu verifikasi</div></a></div>
    <div class="col-6 col-lg"><a class="dstat" href="{{ route('admin.registrations.index', ['status' => 'Sedang diverifikasi']) }}"><span class="ic bg-info bg-opacity-25 text-info"><i class="bi bi-search"></i></span><div class="num">{{ $process }}</div><div class="lbl">Sedang diverifikasi</div></a></div>
    <div class="col-6 col-lg"><a class="dstat" href="{{ route('admin.registrations.index', ['status' => 'Diterima']) }}"><span class="ic bg-success bg-opacity-25 text-success"><i class="bi bi-check-circle"></i></span><div class="num">{{ $ok }}</div><div class="lbl">Diterima</div></a></div>
    <div class="col-12 col-lg"><a class="dstat" href="{{ route('admin.registrations.index', ['status' => 'Ditolak']) }}"><span class="ic bg-danger bg-opacity-25 text-danger"><i class="bi bi-x-circle"></i></span><div class="num">{{ $no }}</div><div class="lbl">Ditolak</div></a></div>
  </section>

  <div class="row g-3 mt-1">
    <div class="col-lg-7">
      <section class="card h-100"><div class="card-body">
        <h2 class="h6">Pendaftar per jurusan</h2>
        @forelse ($byMajor as $row)
          <div class="bar-row">
            <span class="lbl">{{ $row->jurusan_nama }}</span>
            <div class="progress" role="progressbar" aria-label="{{ $row->jurusan_nama }}" aria-valuenow="{{ $row->total }}" aria-valuemin="0" aria-valuemax="{{ $total }}">
              <div class="progress-bar" style="width: {{ $total ? round($row->total / $total * 100) : 0 }}%"></div>
            </div>
            <strong>{{ $row->total }}</strong>
          </div>
        @empty
          <p class="text-muted mb-0">Belum ada pendaftar. Bagikan alamat <code>{{ url('/ppdb') }}</code> kepada calon siswa.</p>
        @endforelse
      </div></section>
    </div>
    <div class="col-lg-5">
      <section class="card h-100"><div class="card-body">
        <h2 class="h6">Status PPDB saat ini</h2>
        <ul class="list-unstyled mb-0 small">
          <li class="mb-2"><i class="bi bi-door-{{ $ppdbOpen ? 'open' : 'closed' }}"></i> Pendaftaran online: <span class="badge bg-{{ $ppdbOpen ? 'success' : 'danger' }}">{{ $ppdbOpen ? 'DIBUKA' : 'DITUTUP' }}</span> <a href="{{ route('admin.settings.edit', ['tab' => 'ppdb']) }}">ubah</a></li>
          <li class="mb-2"><i class="bi bi-calendar-event"></i> Gelombang berjalan: <strong>{{ $wave ? $wave->name : 'tidak ada' }}</strong>{{ $wave ? ' (biaya Non-PSG ' . $wave->fee_label . ')' : '' }} <a href="{{ route('admin.waves.index') }}">atur</a></li>
          <li class="mb-2"><i class="bi bi-person-plus"></i> Mendaftar hari ini: <strong>{{ $today }}</strong></li>
          <li><i class="bi bi-diagram-3"></i> Jalur: PSG <strong>{{ $psg }}</strong> &middot; Non-PSG <strong>{{ $nonPsg }}</strong></li>
        </ul>
      </div></section>
    </div>
  </div>

  {{-- ===== Menu cepat ===== --}}
  @php
    $content = [
      ['admin.sliders.index', 'bi-images', 'Slider Beranda', 'Foto besar yang bergeser di bagian atas halaman depan.', $counts['sliders']],
      ['admin.majors.index', 'bi-mortarboard', 'Jurusan', 'Daftar jurusan, prospek kerja, dan pilihan saat mendaftar.', $counts['majors']],
      ['admin.facilities.index', 'bi-building', 'Fasilitas', 'Lapangan, perpustakaan, lab, dan sarana lain.', $counts['facilities']],
      ['admin.activities.index', 'bi-trophy', 'Kegiatan & Daftar Konten', 'Ekstrakurikuler, OSIS/MPK, budaya sekolah, keunggulan.', $counts['activities']],
      ['admin.gallery.index', 'bi-camera', 'Galeri Kegiatan', 'Kumpulan foto kegiatan sekolah.', $counts['gallery']],
      ['admin.news.index', 'bi-newspaper', 'Berita & Pengumuman', 'Tulis berita, prestasi, dan pengumuman terbaru.', $counts['news']],
      ['admin.staff.index', 'bi-person-badge', 'Guru & Pengurus Yayasan', 'Foto, nama, dan jabatan guru serta pengurus.', $counts['staff']],
      ['admin.settings.edit', 'bi-gear', 'Isi Halaman', 'Teks Beranda, Profil, Kontak (alamat, telepon), dan pengaturan PPDB.', null],
    ];
    $ppdb = [
      ['admin.registrations.index', 'bi-people', 'Data Pendaftar', 'Periksa berkas, ubah status diterima/ditolak, ekspor ke Excel.', null],
      ['admin.waves.index', 'bi-calendar-range', 'Gelombang & Biaya', 'Atur tanggal gelombang dan biaya jalur Non-PSG.', null],
      ['admin.messages.index', 'bi-envelope', 'Pesan Masuk', 'Pesan dari formulir Kontak di website.', $unread ? $unread . ' baru' : null],
    ];
  @endphp
  <h2 class="dash-sec"><i class="bi bi-window-stack"></i> Kelola isi website <small>Perubahan langsung tampil di website setelah disimpan</small></h2>
  <div class="row g-3">
    @foreach ($content as [$route, $icon, $title, $desc, $cnt])
      <div class="col-md-6 col-xl-3">
        <a class="tile" href="{{ route($route) }}">
          <span class="ic"><i class="bi {{ $icon }}"></i></span>
          <span><strong>{{ $title }}</strong><small>{{ $desc }}</small>@if (!is_null($cnt))<span class="badge bg-light text-dark cnt mt-1">{{ $cnt }} data</span>@endif</span>
        </a>
      </div>
    @endforeach
  </div>

  <h2 class="dash-sec"><i class="bi bi-clipboard-check"></i> PPDB & pesan</h2>
  <div class="row g-3">
    @foreach ($ppdb as [$route, $icon, $title, $desc, $cnt])
      <div class="col-md-4">
        <a class="tile" href="{{ route($route) }}">
          <span class="ic"><i class="bi {{ $icon }}"></i></span>
          <span><strong>{{ $title }}</strong><small>{{ $desc }}</small>@if ($cnt)<span class="badge bg-warning text-dark cnt mt-1">{{ $cnt }}</span>@endif</span>
        </a>
      </div>
    @endforeach
  </div>

  {{-- ===== Pendaftar terbaru ===== --}}
  <h2 class="dash-sec"><i class="bi bi-clock-history"></i> Pendaftar terbaru</h2>
  <section class="card"><div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>No. Pendaftaran</th><th>Nama</th><th>Jurusan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse ($latest as $r)
            <tr>
              <td>{{ $r->reg_number }}</td><td>{{ $r->nama }}</td><td>{{ $r->jurusan_nama }}</td>
              <td>{{ $r->created_at->translatedFormat('d M Y') }}</td>
              <td><span class="badge bg-{{ $r->badge }}">{{ $r->status }}</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-navy" href="{{ route('admin.registrations.show', $r) }}">Periksa</a></td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pendaftar.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div></section>

  {{-- ===== Panduan singkat ===== --}}
  <section class="card howto mt-4"><div class="card-body">
    <h2 class="h6"><i class="bi bi-lightbulb text-warning"></i> Panduan singkat admin</h2>
    <div class="row">
      <div class="col-md-6">
        <p class="fw-semibold mb-1">Mengubah isi website</p>
        <ol class="small text-muted">
          <li>Pilih menu di <strong>Konten Website</strong> (atau kotak di atas).</li>
          <li>Klik <strong>Tambah</strong> untuk data baru, atau <strong>Ubah</strong> pada data yang ada.</li>
          <li>Isi, unggah foto, lalu <strong>Simpan</strong>. Cek hasilnya lewat "Lihat website".</li>
          <li>Foto bisa diganti atau dihapus lewat halaman Ubah.</li>
        </ol>
      </div>
      <div class="col-md-6">
        <p class="fw-semibold mb-1">Mengelola pendaftar PPDB</p>
        <ol class="small text-muted">
          <li>Buka <strong>Data Pendaftar</strong>, klik <strong>Periksa</strong> pada pendaftar baru.</li>
          <li>Cek data dan buka tiap dokumen untuk memastikan jelas dan sesuai.</li>
          <li>Ubah status: <em>Sedang diverifikasi</em>, lalu <em>Diterima</em> atau <em>Ditolak</em> (beri catatan bila perlu).</li>
          <li>Pendaftar bisa melihat statusnya sendiri lewat halaman <code>/ppdb/status</code>.</li>
        </ol>
      </div>
    </div>
  </div></section>
@endsection
