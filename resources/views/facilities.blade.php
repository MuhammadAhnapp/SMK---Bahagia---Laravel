@extends('layouts.public')

@section('title', 'Fasilitas')
@section('page_title', 'Fasilitas')

@section('content')
  <section class="section">
    <div class="container">
      <div class="sec-head">
        <h2>Fasilitas Sekolah</h2>
        <p class="sec-sub">Sarana pendukung kegiatan belajar dan praktik siswa.</p>
      </div>
      <div class="row g-4">
        @forelse ($facilities as $f)
          <div class="col-md-6 col-lg-4">
            <article class="card h-100">
              <img src="{{ $f->image_url }}" class="card-img-top" alt="Foto {{ $f->name }}" loading="lazy" />
              <div class="card-body">
                <h3 class="h5">{{ $f->name }}</h3>
                <p class="mb-0">{{ $f->description }}</p>
              </div>
            </article>
          </div>
        @empty
          <p class="text-muted">Belum ada data fasilitas.</p>
        @endforelse
      </div>
    </div>
  </section>
@endsection
