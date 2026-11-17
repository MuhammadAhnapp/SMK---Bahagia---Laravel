@extends('layouts.public')

@section('title', $news->title)
@section('description', \Illuminate\Support\Str::limit($news->excerpt ?: strip_tags((string) $news->content), 150))
@section('page_title', 'Berita')

@section('content')
  <section class="section">
    <div class="container" style="max-width: 860px">
      <span class="badge badge-gold mb-2">{{ $news->category }}</span>
      <h2 class="h3">{{ $news->title }}</h2>
      <time class="small text-muted d-block mb-3" datetime="{{ $news->published_at?->toDateString() }}">{{ $news->published_at?->translatedFormat('d F Y') }}</time>
      @if ($news->image)
        <img src="{{ $news->image_url }}" class="img-fluid rounded-4 mb-4 w-100" alt="Foto berita: {{ $news->title }}" />
      @endif
      <div>{!! nl2br(e($news->content ?: $news->excerpt)) !!}</div>
      <a class="btn btn-outline-navy mt-4" href="{{ route('news.index') }}"><i class="bi bi-arrow-left"></i> Kembali ke daftar berita</a>
    </div>
  </section>

  @if ($others->count())
    <section class="section bg-soft">
      <div class="container">
        <div class="sec-head"><h2>Berita Lainnya</h2></div>
        @include('partials.news-cards', ['items' => $others])
      </div>
    </section>
  @endif
@endsection
