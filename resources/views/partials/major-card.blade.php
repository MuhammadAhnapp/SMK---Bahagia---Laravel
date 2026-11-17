<div class="col-md-6">
  <article class="card h-100">
    <img src="{{ $m->image_url }}" class="card-img-top" alt="Dokumentasi {{ $m->name }}" loading="lazy" />
    <div class="card-body">
      <h3 class="h5">{{ $m->name }}</h3>
      <p class="mb-0">{{ $m->description }}</p>
      @if (count($m->prospect_list))
        <h3 class="h6 mt-3">Prospek Kerja Lulusan</h3>
        <ul class="small ps-3 mb-0">
          @foreach ($m->prospect_list as $p)<li>{{ $p }}</li>@endforeach
        </ul>
      @endif
    </div>
  </article>
</div>
