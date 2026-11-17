@extends('layouts.admin')

@section('title', 'Data Pendaftar')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Data Pendaftar PPDB</h1>
    <a class="btn btn-outline-navy" href="{{ route('admin.registrations.export', request()->query()) }}"><i class="bi bi-download"></i> Download Excel (.xlsx)</a>
  </div>

  <div class="card"><div class="card-body">
    <form class="row g-2 mb-3" method="get" action="{{ route('admin.registrations.index') }}">
      <div class="col-lg-4">
        <label class="visually-hidden" for="q">Cari</label>
        <input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama, nomor pendaftaran, NIK, atau sekolah asal" />
      </div>
      <div class="col-6 col-lg-2">
        <label class="visually-hidden" for="jurusan">Jurusan</label>
        <select class="form-select" id="jurusan" name="jurusan">
          <option value="">Semua jurusan</option>
          @foreach ($majors as $m)<option value="{{ $m->id }}" @selected((string) request('jurusan') === (string) $m->id)>{{ $m->name }}</option>@endforeach
        </select>
      </div>
      <div class="col-6 col-lg-2">
        <label class="visually-hidden" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">Semua status</option>
          @foreach (\App\Models\Registration::STATUSES as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach
        </select>
      </div>
      <div class="col-6 col-lg-2">
        <label class="visually-hidden" for="jalur">Jalur</label>
        <select class="form-select" id="jalur" name="jalur">
          <option value="">Semua jalur</option>
          <option @selected(request('jalur') === 'PSG')>PSG</option>
          <option @selected(request('jalur') === 'Non-PSG')>Non-PSG</option>
        </select>
      </div>
      <div class="col-6 col-lg-2 d-flex gap-2">
        <button class="btn btn-navy flex-fill" type="submit">Filter</button>
        <a class="btn btn-light" href="{{ route('admin.registrations.index') }}">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>No. Pendaftaran</th><th>Nama</th><th>Jurusan</th><th>Jalur</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse ($items as $r)
            <tr>
              <td>{{ $r->reg_number }}</td>
              <td>{{ $r->nama }}</td>
              <td>{{ $r->jurusan_nama }}</td>
              <td>{{ $r->jalur }}</td>
              <td>{{ $r->created_at->translatedFormat('d M Y') }}</td>
              <td><span class="badge bg-{{ $r->badge }}">{{ $r->status }}</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-navy" href="{{ route('admin.registrations.show', $r) }}">Detail</a></td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pendaftar yang cocok.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
  </div></div>
@endsection
