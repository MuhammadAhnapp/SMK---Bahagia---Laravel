<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Beranda') | {{ $setting('school_name', 'SMK Bahagia') }}</title>
    <meta name="description" content="@yield('description', 'Website profil resmi ' . $setting('school_name', 'SMK Bahagia') . ', SMK unggulan untuk calon siswa, orang tua, dan alumni.')" />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48.png') }}" />
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/ppdb.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/animations.css') }}" rel="stylesheet" />
    @stack('head')
  </head>
  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-main sticky-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
          <img src="{{ asset('assets/logo/logo-SMK.png') }}" width="44" height="44" alt="Logo {{ $setting('school_name', 'SMK Bahagia') }}" />
          <span>{{ $setting('school_name', 'SMK Bahagia') }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          @php
            $nav = [
              ['home', 'Beranda', 'home'],
              ['profile', 'Profil Sekolah', 'profile'],
              ['majors', 'Jurusan', 'majors'],
              ['facilities', 'Fasilitas', 'facilities'],
              ['activities', 'Kegiatan', 'activities'],
              ['news.index', 'Berita', 'news.*'],
              ['contact', 'Kontak', 'contact'],
            ];
          @endphp
          <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
            @foreach ($nav as [$route, $label, $pattern])
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" @if (request()->routeIs($pattern)) aria-current="page" @endif href="{{ route($route) }}">{{ $label }}</a>
              </li>
            @endforeach
            <li class="nav-item mt-2 mt-lg-0 ms-lg-2"><a class="btn btn-gold" href="{{ route('ppdb') }}">PPDB</a></li>
          </ul>
        </div>
      </div>
    </nav>

    @hasSection('page_title')
      <header class="page-header">
        <div class="container">
          <h1>@yield('page_title')</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
              @yield('breadcrumb')
              <li class="breadcrumb-item active" aria-current="page">@yield('page_title')</li>
            </ol>
          </nav>
        </div>
      </header>
    @endif

    <main>
      @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-5">
            <h2 class="h5">{{ $setting('school_name', 'SMK Bahagia') }}</h2>
            <p>Sekolah Menengah Kejuruan yang membekali siswa dengan keterampilan, karakter, dan kesiapan menghadapi dunia kerja.</p>
          </div>
          <div class="col-6 col-lg-3">
            <h2 class="h6">Tautan Cepat</h2>
            <ul class="list-unstyled">
              @foreach ($nav as [$route, $label, $pattern])
                <li><a href="{{ route($route) }}">{{ $label }}</a></li>
              @endforeach
              <li><a href="{{ route('ppdb') }}">PPDB</a></li>
            </ul>
          </div>
          <div class="col-6 col-lg-4">
            <h2 class="h6">Kontak</h2>
            <ul class="list-unstyled">
              <li><i class="bi bi-geo-alt"></i> {{ $setting('school_address') }}</li>
              <li><i class="bi bi-telephone"></i> @forelse (\App\Models\Setting::phoneLinks('school_phone') as $i => [$label, $url]){{ $i ? ' & ' : '' }}<a href="{{ $url }}">{{ $label }}</a>@empty{{ $setting('school_phone') }}@endforelse</li>
              <li><i class="bi bi-envelope"></i> {{ $setting('school_email') }}</li>
            </ul>
            <div class="social">
              @if ($setting('school_instagram'))<a href="{{ $setting('school_instagram') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>@endif
              @if ($setting('school_facebook'))<a href="{{ $setting('school_facebook') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>@endif
              @if ($setting('school_youtube'))<a href="{{ $setting('school_youtube') }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>@endif
            </div>
          </div>
        </div>
        <p class="copy">
          &copy; <span id="year">{{ date('Y') }}</span> {{ $setting('school_name', 'SMK Bahagia') }}. Seluruh hak cipta dilindungi. |
          <a href="{{ route('login') }}">Admin</a>
        </p>
      </div>
    </footer>

    <button id="toTop" class="to-top" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/animations.js') }}"></script>
    @stack('scripts')
  </body>
</html>
