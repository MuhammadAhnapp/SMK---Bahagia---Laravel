{{-- Kolom teks/tanggal/angka/textarea. Parameter: name, label, type (default text), col, extra (atribut tambahan), help --}}
@php
  $type = $type ?? 'text';
  $col = $col ?? 6;
  $id = $id ?? $name;
@endphp
<div class="col-md-{{ $col }}">
  <label class="form-label" for="{{ $id }}">{{ $label }}</label>
  @if ($type === 'textarea')
    <textarea class="form-control @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" rows="3" required>{{ old($name) }}</textarea>
  @else
    <input class="form-control @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" {!! $extra ?? '' !!} @if (empty($optional)) required @endif />
  @endif
  @isset($help)<div class="form-text">{{ $help }}</div>@endisset
  <div class="invalid-feedback">{{ $errors->first($name) }}</div>
</div>
