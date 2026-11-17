@extends('layouts.public')

@section('title', 'Kegiatan')
@section('page_title', 'Kegiatan')

@section('content')
  @if ($ekskul->count())
    <section class="section">
      <div class="container">
        <div class="sec-head"><h2>Ekstrakurikuler</h2></div>
        <div class="row g-3">
          @foreach ($ekskul as $a)
            <div class="col-6 col-lg-4">
              <div class="card h-100"><div class="card-body">
                <h3 class="h6">{{ $a->name }}</h3>
                <p class="small mb-0">{{ $a->description }}</p>
              </div></div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if ($organisasi->count())
    <section class="section bg-soft">
      <div class="container">
        <div class="sec-head"><h2>Organisasi Siswa</h2></div>
        <div class="row g-3">
          @foreach ($organisasi as $a)
            <div class="col-md-6">
              <div class="card h-100"><div class="card-body">
                <h3 class="h6">{{ $a->name }}</h3>
                <p class="small mb-0">{{ $a->description }}</p>
              </div></div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if ($akademik->count() || $nonakademik->count())
    <section class="section">
      <div class="container">
        <div class="sec-head"><h2>Kegiatan Akademik dan Nonakademik</h2></div>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="card h-100"><div class="card-body">
              <h3 class="h5">Akademik</h3>
              <ul class="mb-0">@foreach ($akademik as $a)<li>{{ $a->name }}</li>@endforeach</ul>
            </div></div>
          </div>
          <div class="col-md-6">
            <div class="card h-100"><div class="card-body">
              <h3 class="h5">Nonakademik</h3>
              <ul class="mb-0">@foreach ($nonakademik as $a)<li>{{ $a->name }}</li>@endforeach</ul>
            </div></div>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($photos->count())
    <section class="section bg-soft">
      <div class="container">
        <div class="sec-head">
          <h2>Galeri Kegiatan</h2>
          <p class="sec-sub">Klik foto untuk memperbesar.</p>
        </div>
        <div class="row g-3">
          @foreach ($photos as $p)
            <div class="col-6 col-md-3">
              <button class="gallery-item" data-src="{{ $p->image_url }}" aria-label="Perbesar foto kegiatan {{ $loop->iteration }}">
                <img src="{{ $p->image_url }}" class="img-fluid rounded-3" alt="{{ $p->caption ?: 'Dokumentasi kegiatan sekolah ' . $loop->iteration }}" loading="lazy" />
              </button>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    {{-- Lightbox --}}
    <div class="modal fade" id="lightbox" tabindex="-1" aria-label="Foto kegiatan diperbesar" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body p-2">
            <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Tutup"></button>
            <img id="lightboxImg" class="img-fluid w-100 rounded-3 mt-2" alt="Foto kegiatan diperbesar" />
          </div>
        </div>
      </div>
    </div>
  @endif
@endsection
