@extends('layouts.public')

@section('title', 'Jurusan')
@section('page_title', 'Jurusan')

@section('content')
  <section class="section">
    <div class="container">
      <div class="sec-head">
        <h2>Kompetensi Keahlian</h2>
        <p class="sec-sub">Kompetensi keahlian di {{ $setting('school_name') }}, dibagi menjadi jalur PSG dan Non-PSG.</p>
      </div>

      @if ($psg->count())
        <div class="jalur-box jalur-psg mb-4">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <h3 class="h4 mb-0">Jalur PSG</h3><span class="badge bg-success">Gratis</span>
          </div>
          <p class="mb-3"><strong>PSG = Program Sekolah Gratis.</strong> Syarat PSG: <strong>NIK Banten</strong>.</p>
          <div class="row g-4">
            @foreach ($psg as $m) @include('partials.major-card', ['m' => $m]) @endforeach
          </div>
        </div>
      @endif

      @if ($nonPsg->count())
        <div class="jalur-box jalur-nonpsg">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <h3 class="h4 mb-0">Jalur Non-PSG</h3><span class="badge badge-gold">Berbayar</span>
          </div>
          <p class="mb-3">
            Jurusan baru <strong>selalu Non-PSG</strong> walaupun NIK Banten. Jalur Non-PSG terbuka untuk semua pendaftar, termasuk NIK Banten yang memilih
            tidak lewat PSG. Pendaftar NIK non-Banten hanya dapat memilih jalur ini.
            <a href="{{ route('ppdb') }}#gelombang">Lihat biaya per gelombang</a>.
          </p>
          <div class="row g-4">
            @foreach ($nonPsg as $m) @include('partials.major-card', ['m' => $m]) @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection
