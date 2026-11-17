@extends('layouts.public')

@section('title', 'Berita')
@section('page_title', 'Berita')

@section('content')
  <section class="section">
    <div class="container">
      <div class="sec-head"><h2>Berita dan Pengumuman</h2></div>
      <div class="mb-4 d-flex flex-wrap gap-2" role="group" aria-label="Filter kategori">
        <a class="btn btn-sm {{ !$cat ? 'btn-navy' : 'btn-outline-navy' }}" href="{{ route('news.index') }}">Semua</a>
        @foreach (\App\Models\News::CATEGORIES as $c)
          <a class="btn btn-sm {{ $cat === $c ? 'btn-navy' : 'btn-outline-navy' }}" href="{{ route('news.index', ['kategori' => $c]) }}">{{ $c }}</a>
        @endforeach
      </div>
      @include('partials.news-cards', ['items' => $items])
      <div class="mt-4 d-flex justify-content-center">{{ $items->links() }}</div>
    </div>
  </section>
@endsection
