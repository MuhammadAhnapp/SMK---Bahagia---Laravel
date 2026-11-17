@if ($items->isEmpty())
  <p class="text-center text-muted my-4">Belum ada berita.</p>
@else
  <div class="row g-4">
    @foreach ($items as $n)
      <div class="col-md-6 col-lg-4">
        <article class="card h-100">
          <img src="{{ $n->image_url }}" class="card-img-top" alt="Foto berita: {{ $n->title }}" loading="lazy" />
          <div class="card-body d-flex flex-column">
            <span class="badge badge-gold align-self-start mb-2">{{ $n->category }}</span>
            <h3 class="h5">{{ $n->title }}</h3>
            <time class="small text-muted mb-2" datetime="{{ $n->published_at?->toDateString() }}">{{ $n->published_at?->translatedFormat('d F Y') }}</time>
            <p>{{ $n->excerpt }}</p>
            <a class="btn btn-outline-navy btn-sm mt-auto align-self-start" href="{{ route('news.show', $n) }}">Baca Selengkapnya</a>
          </div>
        </article>
      </div>
    @endforeach
  </div>
@endif
