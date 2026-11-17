{{-- Kolom unggah berkas. Parameter: name, label, accept, help, doc (yatim|pindahan, opsional) --}}
@php
  $accept = $accept ?? '.jpg,.jpeg,.png,.pdf';
  $hidden = isset($doc) && !old($doc);
@endphp
<div class="col-md-6 {{ $hidden ? 'd-none' : '' }}" @isset($doc) data-doc="{{ $doc }}" @endisset>
  <label class="form-label" for="{{ $name }}">{{ $label }}</label>
  <input class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" type="file" accept="{{ $accept }}" />
  <div class="form-text">{{ $help ?? 'JPG, PNG, atau PDF, maksimal 2 MB' }}</div>
  <div class="invalid-feedback">{{ $errors->first($name) }}</div>
</div>
