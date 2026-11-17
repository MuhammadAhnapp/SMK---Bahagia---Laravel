@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
  {{-- ========== SLIDER ========== --}}
  @if ($sliders->count())
    <section class="hero-slider" aria-label="Poster dan foto sekolah">
      <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000" data-bs-touch="true">
        <div class="carousel-indicators">
          @foreach ($sliders as $s)
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif aria-label="Slide {{ $loop->iteration }}"></button>
          @endforeach
        </div>
        <div class="carousel-inner">
          @foreach ($sliders as $s)
            <div @class(['carousel-item', 'active' => $loop->first])>
              <img src="{{ $s->image_url }}" @class(['slide-img', 'slide-img-low' => $loop->first]) alt="{{ $s->title }}" @if (!$loop->first) loading="lazy" @endif />
              <div class="carousel-caption slide-caption">
                @if ($s->badge)<span class="badge badge-gold mb-2">{{ $s->badge }}</span>@endif
                @if ($loop->first)<h1>{{ $s->title }}</h1>@else<h2 class="h3">{{ $s->title }}</h2>@endif
                @if ($s->subtitle)<p class="d-none d-md-block">{{ $s->subtitle }}</p>@endif
                @if (($s->button_text && $s->button_url) || ($s->button2_text && $s->button2_url))
                  <div class="d-flex flex-wrap justify-content-center gap-2">
                    @if ($s->button_text && $s->button_url)<a href="{{ url($s->button_url) }}" class="btn btn-light">{{ $s->button_text }}</a>@endif
                    @if ($s->button2_text && $s->button2_url)<a href="{{ url($s->button2_url) }}" class="btn btn-gold">{{ $s->button2_text }}</a>@endif
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ========== SAMBUTAN KEPALA SEKOLAH ========== --}}
  <section class="section" id="sambutan">
    <div class="container">
      <div class="sec-head"><h2>Sambutan Kepala Sekolah</h2></div>
      <div class="row g-4 align-items-center">
        <div class="col-md-4 text-center">
          <img
            src="{{ $setting('principal_photo') ? asset($setting('principal_photo')) : 'https://placehold.co/400x480/0B2A5B/F2B705?text=Kepala+Sekolah' }}"
            class="img-fluid rounded-4" alt="Foto kepala sekolah {{ $setting('school_principal') }}" loading="lazy" />
        </div>
        <div class="col-md-8">
          <p>{!! nl2br(e($setting('principal_greeting'))) !!}</p>
          <p class="fw-semibold mb-0">
            {{ $setting('school_principal') }}<br /><span class="text-muted fw-normal">Kepala Sekolah {{ $setting('school_name', 'SMK Bahagia') }}</span>
          </p>
        </div>
      </div>
    </div>
  </section>

  {{-- ========== MENGAPA MEMILIH KAMI ========== --}}
  @if ($features->count())
    <section class="section bg-soft">
      <div class="container">
        <div class="sec-head"><h2>Mengapa Memilih Kami</h2></div>
        <div class="row g-4">
          @foreach ($features as $f)
            <div class="col-6 col-lg-3">
              <div class="feature">
                <i class="bi {{ $f->icon ?: 'bi-star' }}"></i>
                <h3 class="h6">{{ $f->name }}</h3>
                <p class="mb-0 small">{{ $f->description }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ========== KOMPETENSI KEAHLIAN ========== --}}
  <section class="section">
    <div class="container">
      <div class="sec-head">
        <h2>Kompetensi Keahlian</h2>
        <p class="sec-sub">Pilih bidang keahlian sesuai minat Anda.</p>
      </div>
      <div class="row g-4">
        @foreach ($majors as $m)
          <div class="col-md-4">
            <article class="card h-100">
              <img src="{{ $m->image_url }}" class="card-img-top" alt="Dokumentasi {{ $m->name }}" loading="lazy" />
              <div class="card-body">
                <h3 class="h5">{{ $m->name }}</h3>
                <p class="mb-0">{{ $m->description }}</p>
              </div>
            </article>
          </div>
        @endforeach
      </div>
      <div class="text-center mt-4"><a class="btn btn-navy" href="{{ route('majors') }}">Lihat Semua Jurusan</a></div>
    </div>
  </section>

  {{-- ========== KEGIATAN ========== --}}
  @if ($photos->count())
    <section class="section bg-soft">
      <div class="container">
        <div class="sec-head"><h2>Kegiatan Sekolah</h2></div>
        <div class="row g-3">
          @foreach ($photos as $p)
            <div class="col-md-4">
              <img src="{{ $p->image_url }}" class="img-fluid rounded-3" alt="{{ $p->caption ?: 'Dokumentasi kegiatan sekolah' }}" loading="lazy" />
            </div>
          @endforeach
        </div>
        <div class="text-center mt-4"><a class="btn btn-navy" href="{{ route('activities') }}">Lihat Semua Kegiatan</a></div>
      </div>
    </section>
  @endif

  {{-- ========== BERITA ========== --}}
  <section class="section">
    <div class="container">
      <div class="sec-head"><h2>Berita dan Pengumuman</h2></div>
      @include('partials.news-cards', ['items' => $news])
      <div class="text-center mt-4"><a class="btn btn-navy" href="{{ route('news.index') }}">Lihat Semua Berita</a></div>
    </div>
  </section>

  {{-- ========== CTA ========== --}}
  <section class="cta">
    <div class="container text-center">
      <h2>Siap Bergabung Bersama Kami?</h2>
      <p>
        Pendaftaran peserta didik baru {{ $setting('school_name', 'SMK Bahagia') }} tahun ajaran {{ $setting('ppdb_year') }} kini dapat dilakukan
        online. Lihat persyaratan, gelombang pendaftaran, dan alurnya.
      </p>
      <a href="{{ route('ppdb') }}" class="btn btn-gold btn-lg">Daftar PPDB</a>
    </div>
  </section>
@endsection
