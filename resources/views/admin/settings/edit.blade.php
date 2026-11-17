@extends('layouts.admin')

@section('title', 'Isi Halaman Website')

@php
  $tabs = \App\Models\Setting::TABS;
  [$tabTitle, $tabIcon, $tabDesc, $sections, $tabNote] = $tabs[$tab];
  $fields = \App\Models\Setting::FIELDS;
  $usedIn = \App\Models\Setting::USED_IN;
  $bigText = ['school_mission', 'school_goals', 'ppdb_requirements', 'ppdb_documents', 'principal_greeting', 'school_about'];
  $imageKeys = collect($sections)->flatten()->filter(fn ($k) => $fields[$k][1] === 'image' && !empty($values[$k]));
@endphp

@section('content')
  <h1 class="h4 mb-1">Isi Halaman Website</h1>
  <p class="text-muted small">Pilih halaman yang ingin diubah. Setiap tab = satu halaman di website. Data yang dipakai di beberapa halaman (misalnya alamat) cukup diubah sekali, semua tempat ikut berubah.</p>

  <ul class="nav nav-pills mb-3 flex-wrap gap-1">
    @foreach ($tabs as $slug => $t)
      <li class="nav-item">
        <a class="nav-link {{ $slug === $tab ? 'active' : '' }}" href="{{ route('admin.settings.edit', ['tab' => $slug]) }}"><i class="bi {{ $t[1] }}"></i> {{ $t[0] }}</a>
      </li>
    @endforeach
  </ul>

  <div class="alert alert-light border small py-2">
    <i class="bi bi-info-circle"></i> <strong>{{ $tabTitle }}:</strong> {{ $tabDesc }}
    @if ($tabNote)<br><i class="bi bi-arrow-right-short"></i> {{ $tabNote }}@endif
  </div>

  <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <input type="hidden" name="tab" value="{{ $tab }}" />
    @foreach ($sections as $section => $keys)
      <div class="card mb-3"><div class="card-body p-4">
        <h2 class="h6 mb-3">{{ $section }}</h2>
        <div class="row g-3">
          @foreach ($keys as $key)
            @php
              $def = $fields[$key]; [$label, $type] = $def; $help = $def[2] ?? null;
              $val = old($key, $values[$key] ?? '');
              $shared = $usedIn[$key] ?? null;
            @endphp
            <div class="col-12">
              @if ($type === 'checkbox')
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="s_{{ $key }}" name="{{ $key }}" value="1" @checked(old() ? old($key) : (($values[$key] ?? '1') !== '0')) />
                  <label class="form-check-label" for="s_{{ $key }}">{{ $label }}</label>
                  @if ($help)<div class="form-text">{{ $help }}</div>@endif
                </div>
              @else
                <label class="form-label" for="s_{{ $key }}">{{ $label }}</label>
                @if ($type === 'textarea')
                  <textarea class="form-control" id="s_{{ $key }}" name="{{ $key }}" rows="{{ in_array($key, $bigText) ? 6 : 3 }}">{{ $val }}</textarea>
                @elseif ($type === 'image')
                  @if (!empty($values[$key]))
                    <div class="mb-2 d-flex flex-wrap align-items-end gap-3">
                      <img class="form-img-preview" src="{{ asset($values[$key]) }}" alt="Gambar saat ini" />
                      <button class="btn btn-sm btn-outline-danger" type="submit" form="del_{{ $key }}"><i class="bi bi-trash"></i> Hapus foto</button>
                    </div>
                  @endif
                  <input class="form-control" type="file" id="s_{{ $key }}" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp" />
                @else
                  <input class="form-control" id="s_{{ $key }}" name="{{ $key }}" value="{{ $val }}" />
                @endif
                @if ($help)<div class="form-text">{{ $help }}</div>@endif
              @endif
              @if ($shared)
                <div class="form-text text-primary"><i class="bi bi-link-45deg"></i> Juga tampil di: {{ $shared }}. Diubah di sini, di sana ikut berubah.</div>
              @endif
            </div>
          @endforeach
        </div>
      </div></div>
    @endforeach
    <button class="btn btn-navy" type="submit"><i class="bi bi-check2"></i> Simpan {{ $tabTitle }}</button>
  </form>

  @foreach ($imageKeys as $key)
    <form id="del_{{ $key }}" method="post" action="{{ route('admin.settings.image.destroy', $key) }}" onsubmit="return confirm('Hapus foto ini?')">
      @csrf @method('DELETE')
      <input type="hidden" name="tab" value="{{ $tab }}" />
    </form>
  @endforeach
@endsection
