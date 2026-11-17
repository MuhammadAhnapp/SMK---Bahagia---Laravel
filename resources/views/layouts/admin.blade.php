<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') | Admin {{ $setting('school_name', 'SMK Bahagia') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48.png') }}" />
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/ppdb.css') }}" rel="stylesheet" />
    <style>
      .admin-nav { background: var(--navy); }
      .admin-nav .nav-link, .admin-nav .navbar-brand { color: #fff !important; }
      .admin-nav .nav-link:hover, .admin-nav .nav-link.active { color: var(--gold) !important; }
      .admin-nav .dropdown-menu .dropdown-item.active { background: var(--navy); }
      .thumb { width: 64px; height: 48px; object-fit: cover; border-radius: .4rem; }
      .form-img-preview { max-height: 110px; border-radius: .5rem; border: 1px solid #e5e9f0; }
      .pagination { --bs-pagination-active-bg: var(--navy); --bs-pagination-active-border-color: var(--navy); --bs-pagination-color: var(--navy); }
    </style>
    @stack('head')
  </head>
  <body class="bg-soft">
    @php
      $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
      $contentMenu = [
        ['admin.sliders.*', 'admin.sliders.index', 'Slider Beranda'],
        ['admin.majors.*', 'admin.majors.index', 'Jurusan'],
        ['admin.facilities.*', 'admin.facilities.index', 'Fasilitas'],
        ['admin.activities.*', 'admin.activities.index', 'Kegiatan & Daftar Konten'],
        ['admin.gallery.*', 'admin.gallery.index', 'Galeri Kegiatan'],
        ['admin.news.*', 'admin.news.index', 'Berita & Pengumuman'],
        ['admin.staff.*', 'admin.staff.index', 'Guru & Pengurus Yayasan'],
      ];
    @endphp
    <nav class="navbar navbar-expand-lg navbar-dark admin-nav">
      <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('admin.dashboard') }}">Admin {{ $setting('school_name', 'SMK Bahagia') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu" aria-controls="adminMenu" aria-expanded="false" aria-label="Buka menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminMenu">
          <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.sliders.*', 'admin.majors.*', 'admin.facilities.*', 'admin.activities.*', 'admin.gallery.*', 'admin.news.*', 'admin.staff.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown" aria-expanded="false">Konten Website</a>
              <ul class="dropdown-menu">
                @foreach ($contentMenu as [$pattern, $route, $label])
                  <li><a class="dropdown-item {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.registrations.*', 'admin.waves.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown" aria-expanded="false">PPDB</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}" href="{{ route('admin.registrations.index') }}">Data Pendaftar</a></li>
                <li><a class="dropdown-item {{ request()->routeIs('admin.waves.*') ? 'active' : '' }}" href="{{ route('admin.waves.index') }}">Gelombang & Biaya</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
                Pesan @if ($unreadCount)<span class="badge bg-warning text-dark">{{ $unreadCount }}</span>@endif
              </a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown" aria-expanded="false">Isi Halaman</a>
              <ul class="dropdown-menu">
                @foreach (\App\Models\Setting::TABS as $slug => $t)
                  <li><a class="dropdown-item" href="{{ route('admin.settings.edit', ['tab' => $slug]) }}"><i class="bi {{ $t[1] }}"></i> {{ $t[0] }}</a></li>
                @endforeach
              </ul>
            </li>
          </ul>
          <ul class="navbar-nav align-items-lg-center gap-lg-2">
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Lihat website</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.account.*') ? 'active' : '' }}" href="{{ route('admin.account.edit') }}"><i class="bi bi-person-circle"></i> {{ auth()->user()->username ?: auth()->user()->name }}</a></li>
            <li class="nav-item">
              <form method="post" action="{{ route('logout') }}" onsubmit="return confirm('Keluar dari dashboard admin?')">
                @csrf <button class="btn btn-sm btn-gold" type="submit">Logout</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container py-4">
      @if (session('success'))<div class="alert alert-success alert-dismissible fade show" role="status">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
      @if (session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
      @if ($errors->any())
        <div class="alert alert-danger" role="alert">
          <strong>Data belum disimpan.</strong> Periksa isian berikut:
          <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif
      @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
  </body>
</html>
