@extends('layouts.public')

@section('title', 'Kontak')
@section('page_title', 'Kontak')

@section('content')
  <section class="section">
    <div class="container">
      <div class="sec-head"><h2>Hubungi Kami</h2></div>
      <div class="row g-5">
        <div class="col-lg-5">
          <ul class="list-unstyled">
            <li class="d-flex gap-3 mb-3"><i class="bi bi-geo-alt fs-4 text-gold"></i><div><strong>Alamat</strong><br />{{ $setting('school_address') }}</div></li>
            <li class="d-flex gap-3 mb-3"><i class="bi bi-telephone fs-4 text-gold"></i><div><strong>Telepon</strong><br />
              @forelse (\App\Models\Setting::phoneLinks('school_phone') as $i => [$label, $url]){{ $i ? ' & ' : '' }}<a href="{{ $url }}">{{ $label }}</a>@empty{{ $setting('school_phone') }}@endforelse
            </div></li>
            <li class="d-flex gap-3 mb-3"><i class="bi bi-envelope fs-4 text-gold"></i><div><strong>Email</strong><br />@if (filter_var($setting('school_email'), FILTER_VALIDATE_EMAIL))<a href="mailto:{{ $setting('school_email') }}">{{ $setting('school_email') }}</a>@else{{ $setting('school_email') }}@endif</div></li>
            <li class="d-flex gap-3 mb-3"><i class="bi bi-clock fs-4 text-gold"></i><div><strong>Jam Operasional</strong><br />{!! nl2br(e($setting('school_hours'))) !!}</div></li>
            @if ($setting('school_instagram') || $setting('school_facebook') || $setting('school_youtube'))
              <li class="d-flex gap-3 mb-3">
                <i class="bi bi-share fs-4 text-gold"></i>
                <div>
                  <strong>Media Sosial</strong><br />
                  @if ($setting('school_instagram'))<a href="{{ $setting('school_instagram') }}" target="_blank" rel="noopener">Instagram</a>@endif
                  @if ($setting('school_facebook')) | <a href="{{ $setting('school_facebook') }}" target="_blank" rel="noopener">Facebook</a>@endif
                  @if ($setting('school_youtube')) | <a href="{{ $setting('school_youtube') }}" target="_blank" rel="noopener">YouTube</a>@endif
                </div>
              </li>
            @endif
          </ul>
        </div>
        <div class="col-lg-7">
          <div class="card">
            <div class="card-body p-4">
              <h3 class="h5 mb-3">Kirim Pesan</h3>
              @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
              @endif
              @if ($errors->any())
                <div class="alert alert-danger" role="alert">Pesan belum terkirim. Periksa kolom yang berwarna merah.</div>
              @endif
              <form id="contactForm" method="post" action="{{ route('contact.store') }}" novalidate>
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label" for="nama">Nama lengkap</label>
                      <input class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" type="text" value="{{ old('nama') }}" required />
                      <div class="invalid-feedback">{{ $errors->first('nama') }}</div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label" for="email">Email</label>
                      <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" required />
                      <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="subjek">Subjek</label>
                  <input class="form-control @error('subjek') is-invalid @enderror" id="subjek" name="subjek" type="text" value="{{ old('subjek') }}" required />
                  <div class="invalid-feedback">{{ $errors->first('subjek') }}</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="pesan">Pesan</label>
                  <textarea class="form-control @error('pesan') is-invalid @enderror" id="pesan" name="pesan" rows="5" required>{{ old('pesan') }}</textarea>
                  <div class="invalid-feedback">{{ $errors->first('pesan') }}</div>
                </div>
                <button class="btn btn-navy" type="submit">Kirim pesan</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      @php $mapEmbed = \App\Models\Setting::mapsEmbed(); $mapLink = \App\Models\Setting::mapsLink(); @endphp
      @if ($mapEmbed)
        <div class="ratio ratio-21x9 mt-5">
          <iframe src="{{ $mapEmbed }}" title="Peta lokasi {{ $setting('school_name') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded-4 border-0" allowfullscreen></iframe>
        </div>
      @elseif ($mapLink)
        <p class="mt-5 text-center"><a class="btn btn-outline-navy" href="{{ $mapLink }}" target="_blank" rel="noopener"><i class="bi bi-geo-alt"></i> Buka di Google Maps</a></p>
      @endif
    </div>
  </section>
@endsection
