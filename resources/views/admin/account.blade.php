@extends('layouts.admin')

@section('title', 'Akun Admin')

@section('content')
  <h1 class="h4 mb-3">Akun Admin</h1>
  <div class="card" style="max-width: 560px"><div class="card-body p-4">
    <form method="post" action="{{ route('admin.account.update') }}">
      @csrf @method('PUT')
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required />
      </div>
      <hr />
      <div class="mb-3">
        <label class="form-label" for="password">Password baru</label>
        <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" />
        <div class="form-text">Kosongkan jika tidak ingin mengganti password. Minimal 8 karakter.</div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password_confirmation">Ulangi password baru</label>
        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
      </div>
      <div class="mb-3">
        <label class="form-label" for="current_password">Password saat ini (untuk konfirmasi)</label>
        <input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required />
      </div>
      <button class="btn btn-navy" type="submit">Simpan</button>
    </form>
  </div></div>
@endsection
