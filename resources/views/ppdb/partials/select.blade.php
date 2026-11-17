{{-- Kolom pilihan. Parameter: name, label, options (array nilai => teks), col, help --}}
@php $col = $col ?? 6; $id = $id ?? $name; @endphp
<div class="col-md-{{ $col }}">
  <label class="form-label" for="{{ $id }}">{{ $label }}</label>
  <select class="form-select @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" required>
    <option value="">Pilih...</option>
    @foreach ($options as $val => $text)
      <option value="{{ $val }}" @selected((string) old($name) === (string) $val)>{{ $text }}</option>
    @endforeach
  </select>
  @isset($help)<div class="form-text">{{ $help }}</div>@endisset
  <div class="invalid-feedback">{{ $errors->first($name) }}</div>
</div>
