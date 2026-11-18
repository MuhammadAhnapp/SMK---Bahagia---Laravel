@extends('layouts.public')

@section('title', 'Bukti Pendaftaran ' . $r->reg_number)

@section('content')
  {{-- id="daftar" dipakai CSS cetak: saat dicetak hanya lembar ini yang muncul (1 halaman A4) --}}
  <section class="section bg-soft" id="daftar">
    <div class="container" style="max-width: 900px">
      <div class="alert alert-success no-print" role="status">
        <strong>Pendaftaran berhasil.</strong> Tekan tombol "Download bukti pendaftaran" untuk menyimpan lembar pendaftaran (PDF),
        lalu bawa lembar ini ke sekolah.
        <span class="d-block small mt-1">Simpan nomor pendaftaran <strong>{{ $r->reg_number }}</strong> dan alamat halaman ini untuk memantau status lewat menu Cek Status.</span>
      </div>

      <div id="sheet" class="print-sheet">
        <div class="sheet-head">
          <img src="{{ asset('assets/logo/logo-SMK.png') }}" alt="" width="56" height="56" />
          <div>
            <div class="sheet-school">{{ strtoupper($setting('school_name')) }}</div>
            <div class="sheet-addr">{{ $setting('school_address') }}</div>
          </div>
        </div>
        <h3 class="sheet-title">{{ $setting('receipt_title') }}</h3>
        <div class="sheet-top">
          <div>
            <div class="receipt-no">{{ $r->reg_number }}</div>
            <div class="small">Tanggal daftar: {{ $r->created_at->translatedFormat('d F Y, H:i') }}</div>
          </div>
          <div class="sheet-foto">
            @if ($hasPhoto)<img src="{{ route('ppdb.photo', $r->public_token) }}" alt="Foto siswa" />@else<span>Foto</span>@endif
          </div>
        </div>
        <div class="sheet-cols">
          <table class="sheet-tbl"><caption>Data Diri Siswa</caption><tbody>
            <tr><th scope="row">Nama lengkap</th><td>{{ $r->nama }}</td></tr>
            <tr><th scope="row">NIK</th><td>{{ $r->nik }}</td></tr>
            <tr><th scope="row">Asal NIK</th><td>{{ $r->nik_asal === 'Banten' ? 'NIK Banten' : 'NIK non-Banten' }}</td></tr>
            <tr><th scope="row">Tempat, tgl. lahir</th><td>{{ $r->tempat_lahir }}, {{ $r->tgl_lahir->translatedFormat('d F Y') }}</td></tr>
            <tr><th scope="row">Jenis kelamin</th><td>{{ $r->jk }}</td></tr>
            <tr><th scope="row">Agama</th><td>{{ $r->agama }}</td></tr>
            <tr><th scope="row">Alamat</th><td>{{ $r->alamat }}</td></tr>
            <tr><th scope="row">Telepon siswa</th><td>{{ $r->hp }}</td></tr>
            <tr><th scope="row">Email</th><td>{{ $r->email ?: '-' }}</td></tr>
          </tbody></table>
          <table class="sheet-tbl"><caption>Sekolah Asal dan Pilihan</caption><tbody>
            <tr><th scope="row">Jenjang asal</th><td>{{ $r->jenjang }}</td></tr>
            <tr><th scope="row">Nama sekolah asal</th><td>{{ $r->asal_sekolah }}</td></tr>
            <tr><th scope="row">Tahun lulus</th><td>{{ $r->tahun_lulus }}</td></tr>
            <tr><th scope="row">Jurusan</th><td>{{ $r->jurusan_nama }}</td></tr>
            <tr><th scope="row">Jalur</th><td>{{ $r->jalur === 'PSG' ? 'PSG (Program Sekolah Gratis)' : 'Non-PSG' }}</td></tr>
            <tr><th scope="row">Gelombang</th><td>{{ $r->wave_name }}</td></tr>
            <tr><th scope="row">Biaya</th><td>{{ $r->jalur === 'PSG' ? 'Gratis (PSG)' : ($r->biaya ? 'Rp ' . number_format($r->biaya, 0, ',', '.') : 'Sesuai gelombang') }}</td></tr>
          </tbody></table>
          <table class="sheet-tbl"><caption>Data Orang Tua / Wali</caption><tbody>
            <tr><th scope="row">Nama</th><td>{{ $r->ortu_nama }}</td></tr>
            <tr><th scope="row">WhatsApp</th><td>{{ $r->ortu_hp }}</td></tr>
            <tr><th scope="row">Pekerjaan</th><td>{{ $r->ortu_kerja }}</td></tr>
            <tr><th scope="row">Anak yatim</th><td>{{ $r->yatim ? 'Ya' : 'Tidak' }}</td></tr>
            <tr><th scope="row">Siswa pindahan</th><td>{{ $r->pindahan ? 'Ya' : 'Tidak' }}</td></tr>
          </tbody></table>
          <table class="sheet-tbl"><caption>Berkas yang di-upload</caption><tbody>
            <tr><td>{{ $r->documents->map->label->join(', ') ?: '-' }}</td></tr>
          </tbody></table>
        </div>
        <p class="sheet-note">{!! nl2br(e($setting('receipt_note'))) !!}</p>
      </div>

      <div class="d-flex flex-wrap gap-2 mt-3 no-print">
        <button class="btn btn-navy" id="btnDownload" type="button"><i class="bi bi-download"></i> Download bukti pendaftaran</button>
        <a class="btn btn-outline-navy" href="{{ route('ppdb.status') }}">Cek status pendaftaran</a>
        <a class="btn btn-outline-navy" href="{{ route('ppdb') }}">Kembali ke halaman PPDB</a>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script src="{{ asset('js/vendor/html2pdf.bundle.min.js') }}"></script>
  <script>
    document.getElementById('btnDownload').addEventListener('click', async function () {
      const btn = this, label = btn.innerHTML;
      btn.disabled = true; btn.innerHTML = 'Menyiapkan PDF...';
      // Salin lembar ke wadah berukuran tetap (A4) supaya hasil PDF sama di HP maupun komputer
      const wrap = document.createElement('div');
      wrap.style.cssText = 'position:fixed;left:-10000px;top:0;width:700px;background:#fff';
      const clone = document.getElementById('sheet').cloneNode(true);
      clone.style.cssText = 'border:0;padding:0;font-size:13px';
      clone.querySelector('.sheet-cols').style.gridTemplateColumns = '1fr 1fr';
      wrap.appendChild(clone); document.body.appendChild(wrap);
      try {
        const imgs = [...clone.querySelectorAll('img')];
        await Promise.all(imgs.map(i => i.complete ? 1 : new Promise(r => { i.onload = i.onerror = r; })));
        await html2pdf().set({
          margin: 12,
          filename: 'Bukti-Pendaftaran-{{ str_replace(['/', '\\'], '-', $r->reg_number) }}.pdf',
          image: { type: 'jpeg', quality: 0.98 },
          html2canvas: { scale: 2, useCORS: true, scrollX: 0, scrollY: 0 },
          jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        }).from(clone).save();
      } catch (e) {
        alert('PDF gagal dibuat. Coba lagi, atau gunakan Ctrl+P untuk mencetak halaman ini.');
      } finally {
        wrap.remove(); btn.disabled = false; btn.innerHTML = label;
      }
    });
  </script>
@endpush
