@extends('layouts.public')

@section('title', 'Cek Status Pendaftaran')
@section('page_title', 'Cek Status Pendaftaran')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('ppdb') }}">PPDB</a></li>@endsection

@section('content')
  <section class="section">
    <div class="container" style="max-width: 640px">
      <div class="card"><div class="card-body p-4">
        <p class="small text-muted">Masukkan nomor pendaftaran (contoh: PPDB-{{ \App\Models\Setting::regYear() }}-0001) dan tanggal lahir siswa sesuai formulir.</p>
        <form method="post" action="{{ route('ppdb.status.check') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label" for="reg_number">Nomor pendaftaran</label>
            <input class="form-control @error('reg_number') is-invalid @enderror" id="reg_number" name="reg_number" value="{{ old('reg_number') }}" required />
            <div class="invalid-feedback">{{ $errors->first('reg_number') }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="tgl_lahir">Tanggal lahir siswa</label>
            <input class="form-control @error('tgl_lahir') is-invalid @enderror" id="tgl_lahir" name="tgl_lahir" type="date" value="{{ old('tgl_lahir') }}" required />
            <div class="invalid-feedback">{{ $errors->first('tgl_lahir') }}</div>
          </div>
          <button class="btn btn-navy" type="submit">Cek status</button>
        </form>
      </div></div>

      @if (!empty($searched))
        @if ($result)
          <div class="card mt-4"><div class="card-body p-4">
            <div class="small text-muted">Nomor pendaftaran</div>
            <div class="receipt-no">{{ $result->reg_number }}</div>
            <table class="table receipt mt-3 mb-0"><tbody>
              <tr><th>Nama</th><td>{{ $result->nama }}</td></tr>
              <tr><th>Jurusan</th><td>{{ $result->jurusan_nama }}</td></tr>
              <tr><th>Jalur</th><td>{{ $result->jalur }}</td></tr>
              <tr><th>Tanggal daftar</th><td>{{ $result->created_at->translatedFormat('d F Y') }}</td></tr>
              <tr><th>Status</th><td><span class="badge bg-{{ $result->badge }}">{{ $result->status }}</span></td></tr>
            </tbody></table>
            <a class="btn btn-outline-navy btn-sm mt-3" href="{{ route('ppdb.receipt', $result->public_token) }}">Lihat / cetak lembar daftar ulang</a>
          </div></div>
        @else
          <div class="alert alert-warning mt-4" role="alert">Data tidak ditemukan. Periksa kembali nomor pendaftaran dan tanggal lahir.</div>
        @endif
      @endif
    </div>
  </section>
@endsection
