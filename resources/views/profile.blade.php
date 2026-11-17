@extends('layouts.public')

@section('title', 'Profil Sekolah')
@section('page_title', 'Profil Sekolah')

@section('content')
  {{-- ========== IDENTITAS ========== --}}
  <section class="section">
    <div class="container">
      <div class="sec-head"><h2>Identitas Sekolah</h2></div>
      <div class="table-responsive">
        <table class="table table-bordered bg-white mb-0">
          <tbody>
            <tr><th scope="row">Nama Sekolah</th><td>{{ $setting('school_name') }}</td></tr>
            <tr><th scope="row">NPSN</th><td>{{ $setting('school_npsn') }}</td></tr>
            <tr><th scope="row">Tahun Berdiri</th><td>{{ $setting('school_founded') }}</td></tr>
            <tr><th scope="row">Alamat</th><td>{{ $setting('school_address') }}</td></tr>
            <tr><th scope="row">Akreditasi</th><td>{{ $setting('school_accreditation') }}</td></tr>
            <tr><th scope="row">Kepala Sekolah</th><td>{{ $setting('school_principal') }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="section bg-soft">
    <div class="container">
      <div class="sec-head"><h2>Tentang Kami</h2></div>
      <p>{!! nl2br(e($setting('school_about'))) !!}</p>
    </div>
  </section>

  {{-- ========== VISI & MISI ========== --}}
  <section class="section">
    <div class="container">
      <div class="sec-head"><h2>Visi & Misi</h2></div>
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="card h-100"><div class="card-body">
            <h3 class="h5">Visi</h3>
            <p class="mb-0">{{ $setting('school_vision') }}</p>
          </div></div>
        </div>
        <div class="col-lg-7">
          <div class="card h-100"><div class="card-body">
            <h3 class="h5">Misi</h3>
            <ol class="mb-0">
              @foreach (\App\Models\Setting::lines('school_mission') as $line)<li>{{ $line }}</li>@endforeach
            </ol>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <section class="section bg-soft">
    <div class="container">
      <div class="sec-head"><h2>Tujuan Pendidikan</h2></div>
      <ul class="goal">
        @foreach (\App\Models\Setting::lines('school_goals') as $line)<li>{{ $line }}</li>@endforeach
      </ul>
    </div>
  </section>

  {{-- ========== BUDAYA SEKOLAH ========== --}}
  @if ($culture->count())
    <section class="section bg-soft">
      <div class="container">
        <div class="sec-head"><h2>Lingkungan dan Budaya Sekolah</h2></div>
        <div class="row g-4">
          @foreach ($culture as $c)
            <div class="col-md-4">
              <div class="card h-100"><div class="card-body">
                <h3 class="h5">{{ $c->name }}</h3>
                <p class="mb-0">{{ $c->description }}</p>
              </div></div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ========== YAYASAN ========== --}}
  @if ($yayasan->count())
    <section class="section" id="yayasan">
      <div class="container">
        <div class="sec-head">
          <h2>Pengurus Yayasan</h2>
          <p class="sec-sub">Yayasan Islam Al-Sa'adah sebagai penyelenggara {{ $setting('school_name') }}.</p>
        </div>
        <div class="row g-4 justify-content-center">
          @foreach ($yayasan as $s)
            @include('partials.staff-card', ['s' => $s])
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ========== GURU ========== --}}
  @if ($teachers->count())
    <section class="section bg-soft" id="guru">
      <div class="container">
        <div class="sec-head">
          <h2>Guru dan Tenaga Pendidik</h2>
          <p class="sec-sub">{{ $setting('school_name') }} didukung {{ $teachers->count() }} pendidik dan tenaga kependidikan.</p>
        </div>
        <div class="row g-4">
          @foreach ($teachers as $s)
            @include('partials.staff-card', ['s' => $s])
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
