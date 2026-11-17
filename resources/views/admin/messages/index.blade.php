@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
  <h1 class="h4 mb-3">Pesan Masuk</h1>
  <p class="text-muted small">Pesan dari formulir "Kirim Pesan" di halaman Kontak.</p>
  <div class="card"><div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Pengirim</th><th>Subjek</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse ($items as $m)
            <tr @class(['fw-semibold' => !$m->is_read])>
              <td>{{ $m->nama }}<div class="small text-muted fw-normal">{{ $m->email }}</div></td>
              <td>{{ \Illuminate\Support\Str::limit($m->subjek, 60) }}</td>
              <td>{{ $m->created_at->translatedFormat('d M Y H:i') }}</td>
              <td><span class="badge bg-{{ $m->is_read ? 'secondary' : 'warning text-dark' }}">{{ $m->is_read ? 'Dibaca' : 'Baru' }}</span></td>
              <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-navy" href="{{ route('admin.messages.show', $m) }}">Buka</a>
                <form class="d-inline" method="post" action="{{ route('admin.messages.destroy', $m) }}" onsubmit="return confirm('Hapus pesan ini?')">
                  @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
  </div></div>
@endsection
