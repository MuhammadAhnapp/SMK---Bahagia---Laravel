@extends('layouts.admin')

@section('title', ($item ? 'Ubah ' : 'Tambah ') . $crud['singular'])

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ $item ? 'Ubah' : 'Tambah' }} {{ $crud['singular'] }}</h1>
    <a class="btn btn-light" href="{{ route($crud['route'] . '.index') }}">&larr; Kembali</a>
  </div>

  <form method="post" enctype="multipart/form-data" action="{{ $item ? route($crud['route'] . '.update', $item->id) : route($crud['route'] . '.store') }}">
    @csrf
    @if ($item) @method('PUT') @endif
    @php $deleteForms = []; @endphp
    <div class="card"><div class="card-body p-4"><div class="row g-3">
      @foreach ($crud['fields'] as $f)
        @php
          $name = $f['name'];
          $type = $f['type'];
          $value = old($name, $item ? $item->{$name} : (request()->query($name) ?? ($f['default'] ?? null)));
          if ($type === 'datetime') {
              if (!$value && !$item && !empty($f['default_now'])) { $value = now(); }
              $value = $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : '';
          } elseif ($type === 'date') {
              $value = $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d') : '';
          }
          $cls = $errors->has($name) ? ' is-invalid' : '';
        @endphp
        <div class="col-md-{{ $f['col'] ?? 12 }}" @if (!empty($f['show_for'])) data-show-for='@json($f['show_for'])' @endif>
          @if ($type === 'checkbox')
            <div class="form-check">
              <input class="form-check-input{{ $cls }}" type="checkbox" id="f_{{ $name }}" name="{{ $name }}" value="1" @checked(old() ? old($name) : ($item ? $item->{$name} : ($f['default'] ?? false))) />
              <label class="form-check-label" for="f_{{ $name }}">{{ $f['label'] }}</label>
              @if (!empty($f['help']))<div class="form-text">{{ $f['help'] }}</div>@endif
            </div>
          @else
            <label class="form-label" for="f_{{ $name }}">{{ $f['label'] }}</label>
            @switch($type)
              @case('textarea')
                <textarea class="form-control{{ $cls }}" id="f_{{ $name }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}">{{ $value }}</textarea>
                @break
              @case('select')
                <select class="form-select{{ $cls }}" id="f_{{ $name }}" name="{{ $name }}">
                  <option value="">Pilih...</option>
                  @foreach ($f['options'] as $k => $label)
                    <option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $label }}</option>
                  @endforeach
                </select>
                @break
              @case('image')
                @if ($item && $item->{$name})
                  @php
                    $resKey = \Illuminate\Support\Str::after($crud['route'], 'admin.');
                    $canRemove = empty($f['required']) && in_array($resKey, ['majors', 'facilities', 'news', 'staff'], true);
                    $deleteForms[] = $canRemove
                      ? ['id' => 'del_' . $name, 'url' => route('admin.image.destroy', [$resKey, $item->id, $name]), 'ask' => 'Hapus foto ini? Data lainnya tetap tersimpan.']
                      : ['id' => 'del_' . $name, 'url' => route($crud['route'] . '.destroy', $item->id), 'ask' => 'Foto ini wajib ada, jadi menghapusnya akan menghapus seluruh data ' . $crud['singular'] . ' ini. Lanjutkan?'];
                  @endphp
                  <div class="mb-2 d-flex flex-wrap align-items-end gap-3">
                    <img class="form-img-preview" src="{{ \App\Support\Uploads::url($item->{$name}) }}" alt="Gambar saat ini" />
                    <button class="btn btn-sm btn-outline-danger" type="submit" form="del_{{ $name }}"><i class="bi bi-trash"></i> {{ $canRemove ? 'Hapus foto' : 'Hapus foto & data ini' }}</button>
                  </div>
                  <div class="form-text mb-1">Gambar saat ini. Pilih file baru hanya jika ingin menggantinya{{ $canRemove ? '' : ' (foto wajib ada)' }}.</div>
                @endif
                <input class="form-control{{ $cls }}" type="file" id="f_{{ $name }}" name="{{ $name }}" accept=".jpg,.jpeg,.png,.webp" />
                @break
              @default
                <input class="form-control{{ $cls }}" id="f_{{ $name }}" name="{{ $name }}"
                  type="{{ $type === 'datetime' ? 'datetime-local' : ($type === 'money' ? 'text' : $type) }}" value="{{ $value }}"
                  @if ($type === 'number') min="0" @endif @if ($type === 'money') inputmode="numeric" placeholder="2600000" @endif />
            @endswitch
            @if (!empty($f['help']))<div class="form-text">{{ $f['help'] }}</div>@endif
            @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          @endif
        </div>
      @endforeach
    </div></div></div>
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-navy" type="submit">Simpan</button>
      <a class="btn btn-light" href="{{ route($crud['route'] . '.index') }}">Batal</a>
    </div>
  </form>

  {{-- Formulir hapus foto (di luar formulir utama karena HTML tidak boleh bersarang) --}}
  @foreach ($deleteForms as $df)
    <form id="{{ $df['id'] }}" method="post" action="{{ $df['url'] }}" onsubmit="return confirm(@js($df['ask']))">
      @csrf @method('DELETE')
    </form>
  @endforeach
@endsection

@push('scripts')
  <script>
    // Sembunyikan kolom yang tidak relevan untuk jenis yang dipilih (khusus form yang punya kolom "show_for")
    (function () {
      const sel = document.getElementById('f_type');
      const boxes = document.querySelectorAll('[data-show-for]');
      if (!sel || !boxes.length) return;
      const sync = () => boxes.forEach(b => b.classList.toggle('d-none', !JSON.parse(b.dataset.showFor).includes(sel.value)));
      sel.addEventListener('change', sync);
      sync();
    })();
  </script>
@endpush
