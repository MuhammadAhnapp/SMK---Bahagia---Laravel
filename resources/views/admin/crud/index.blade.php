@extends('layouts.admin')

@section('title', $crud['title'])

@section('content')
  @php
    $tabs = $crud['tabs'] ?? [];
    $active = ($crud['active_tab'] ?? null);
    $active = ($active && isset($tabs[$active])) ? $active : null;
    $createParams = $active ? [$crud['tab_param'] => $active] : [];
  @endphp
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">{{ $crud['title'] }}</h1>
    <a class="btn btn-navy" href="{{ route($crud['route'] . '.create', $createParams) }}">
      <i class="bi bi-plus-lg"></i> Tambah {{ $active ? $tabs[$active][0] : $crud['singular'] }}
    </a>
  </div>
  @if ($tabs)
    <ul class="nav nav-pills mb-3 gap-1">
      <li class="nav-item"><a class="nav-link {{ !$active ? 'active' : '' }}" href="{{ route($crud['route'] . '.index') }}">Semua</a></li>
      @foreach ($tabs as $key => [$label, $count])
        <li class="nav-item">
          <a class="nav-link {{ $active === $key ? 'active' : '' }}" href="{{ route($crud['route'] . '.index', [$crud['tab_param'] => $key]) }}">
            {{ $label }} <span class="badge bg-light text-dark">{{ $count }}</span>
          </a>
        </li>
      @endforeach
    </ul>
  @endif
  @if ($crud['hint'])<p class="text-muted small">{{ $crud['hint'] }}</p>@endif

  <div class="card"><div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            @foreach ($crud['columns'] as $col)<th>{{ $col['label'] }}</th>@endforeach
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($items as $item)
            <tr>
              @foreach ($crud['columns'] as $col)
                @php $val = $item->{$col['name']}; @endphp
                <td>
                  @switch($col['type'] ?? 'text')
                    @case('image')
                      <img class="thumb" src="{{ $item->image_url }}" alt="" loading="lazy" />
                      @break
                    @case('bool')
                      <span class="badge bg-{{ $val ? 'success' : 'secondary' }}">{{ $val ? 'Ya' : 'Tidak' }}</span>
                      @break
                    @case('date')
                      {{ $val ? $val->translatedFormat('d M Y') : '-' }}
                      @break
                    @case('money')
                      Rp {{ number_format((int) $val, 0, ',', '.') }}
                      @break
                    @case('map')
                      {{ $col['options'][$val] ?? $val }}
                      @break
                    @default
                      {{ \Illuminate\Support\Str::limit((string) $val, 70) }}
                  @endswitch
                </td>
              @endforeach
              <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-navy" href="{{ route($crud['route'] . '.edit', $item->id) }}">Ubah</a>
                <form class="d-inline" method="post" action="{{ route($crud['route'] . '.destroy', $item->id) }}" onsubmit="return confirm('Hapus {{ $crud['singular'] }} ini? Tindakan ini tidak dapat dibatalkan.')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="{{ count($crud['columns']) + 1 }}" class="text-center text-muted py-4">Belum ada data. Klik "Tambah {{ $crud['singular'] }}".</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
  </div></div>
@endsection
