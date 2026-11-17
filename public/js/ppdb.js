/* ppdb.js - validasi formulir pendaftaran di browser (validasi resmi tetap dilakukan server Laravel).
   Data pendukung (gelombang berjalan, tahun) datang dari window.PPDB_CFG yang diisi oleh halaman ppdb. */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formPpdb');
  if (!form) return;
  const CFG = window.PPDB_CFG || { wave: null, thisYear: new Date().getFullYear() };
  const $ = id => document.getElementById(id);
  const thisYear = CFG.thisYear;
  const wajib = msg => v => (v ? '' : msg);

  // Aturan validasi tiap kolom: mengembalikan pesan error, atau '' jika valid
  const rules = {
    nama: v =>
      v.length < 3
        ? 'Nama lengkap wajib diisi (minimal 3 huruf).'
        : /^[A-Za-z .,'-]+$/.test(v)
          ? ''
          : 'Nama hanya boleh berisi huruf.',
    nik_asal: wajib('Pilih asal NIK: NIK Banten atau non-Banten.'),
    jalur: v =>
      !v
        ? 'Pilih jalur pendaftaran (PSG atau Non-PSG).'
        : v === 'PSG' && !psgTersedia()
          ? 'Jalur PSG hanya untuk NIK Banten dan jurusan yang membuka jalur PSG.'
          : '',
    nik: v => (/^\d{16}$/.test(v) ? '' : 'NIK harus 16 angka, tanpa spasi atau tanda baca.'),
    tempat_lahir: wajib('Tempat lahir wajib diisi.'),
    tgl_lahir: v => {
      if (!v) return 'Tanggal lahir wajib diisi.';
      const age = (Date.now() - new Date(v)) / 31557600000;
      return age < 12 || age > 25 ? 'Tanggal lahir tidak sesuai (usia harus 12-25 tahun).' : '';
    },
    jk: wajib('Pilih jenis kelamin.'),
    agama: wajib('Pilih agama.'),
    alamat: v => (v.length < 10 ? 'Alamat lengkap wajib diisi (minimal 10 karakter).' : ''),
    hp: v => (/^(08|628)\d{8,12}$/.test(v) ? '' : 'Nomor telepon harus diawali 08 atau 628, berisi 10-14 angka.'),
    // Email boleh kosong; jika diisi, formatnya harus benar
    email: v =>
      v === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? '' : 'Format email belum benar, contoh: nama@email.com.',
    jenjang: wajib('Pilih jenjang sekolah asal (SMP atau MTs).'),
    asal_sekolah: wajib('Nama sekolah asal wajib diisi.'),
    tahun_lulus: v =>
      +v >= 2000 && +v <= thisYear + 1 ? '' : `Tahun lulus harus antara 2000 dan ${thisYear + 1}.`,
    jurusan: wajib('Pilih jurusan yang diinginkan.'),
    ortu_nama: v => (v.length < 3 ? 'Nama orang tua/wali wajib diisi.' : ''),
    ortu_hp: v => (/^(08|628)\d{8,12}$/.test(v) ? '' : 'Nomor WhatsApp harus diawali 08 atau 628, berisi 10-14 angka.'),
    ortu_kerja: wajib('Pekerjaan wajib diisi.')
  };
  const dokumen = ['image/jpeg', 'image/png', 'application/pdf'],
    fmt = [dokumen, 'JPG, PNG, atau PDF'];
  const fileRules = {
    foto: [['image/jpeg', 'image/png'], 'JPG atau PNG'],
    formulir: fmt,
    kk: fmt,
    akta: fmt,
    ijazah: fmt,
    surat_kematian: fmt,
    mutasi: fmt,
    skbb: fmt,
    sktm: fmt
  };
  // Berkas kondisional (yatim/pindahan) hanya divalidasi jika kategorinya dicentang
  const aktif = el => {
    const w = el.closest('[data-doc]');
    return !w || $(w.dataset.doc).checked;
  };
  const MAX = 2 * 1024 * 1024;

  function validate(el) {
    if (el.type === 'checkbox' && el.id !== 'setuju') return true; // kategori yatim/pindahan tidak divalidasi
    let msg = '';
    if (el.type === 'file') {
      if (!aktif(el)) {
        el.classList.remove('is-invalid', 'is-valid');
        return true;
      }
      const f = el.files[0],
        [tipe, label] = fileRules[el.id];
      msg = !f
        ? el.id === 'sktm'
          ? ''
          : 'Silakan pilih file terlebih dahulu.'
        : !tipe.includes(f.type)
          ? `Format file harus ${label}.`
          : f.size > MAX
            ? 'Ukuran file terlalu besar. Maksimal 2 MB.'
            : '';
    } else if (el.type === 'checkbox') {
      msg = el.checked ? '' : 'Centang pernyataan ini untuk melanjutkan.';
    } else {
      msg = rules[el.id](el.value.trim());
      if (el.id === 'email' && !el.value.trim()) {
        // opsional dan kosong: bersihkan tanda
        el.classList.remove('is-invalid', 'is-valid');
        return true;
      }
    }
    el.classList.toggle('is-invalid', !!msg);
    el.classList.toggle('is-valid', !msg);
    const fb = el.parentElement.querySelector('.invalid-feedback');
    if (fb) fb.textContent = msg;
    return !msg;
  }
  // Kolom yang divalidasi (input tersembunyi seperti _token tidak ikut)
  const fields = [...form.querySelectorAll('input:not([type=hidden]),select,textarea')];
  fields.forEach(el => {
    el.addEventListener('blur', () => validate(el));
    el.addEventListener('change', () => validate(el));
  });

  // ===== Tombol upload berbahasa Indonesia =====
  // Teks "Choose file / No file chosen" ditentukan browser, jadi input asli disembunyikan dan diganti tombol sendiri.
  form.querySelectorAll('input[type=file]').forEach(inp => {
    const KOSONG = 'Belum ada file yang dipilih';
    inp.classList.add('file-native');
    inp.tabIndex = -1;
    inp.parentElement.classList.add('file-wrap');
    const ui = document.createElement('div');
    ui.className = 'file-ui';
    ui.innerHTML = `<button type="button" class="btn btn-outline-navy btn-sm">Pilih file</button><span class="file-name">${KOSONG}</span>`;
    inp.after(ui);
    const btn = ui.querySelector('button'),
      nama = ui.querySelector('.file-name');
    const lbl = form.querySelector(`label[for="${inp.id}"]`);
    if (lbl) btn.setAttribute('aria-label', 'Pilih file untuk: ' + lbl.textContent.trim());
    btn.addEventListener('click', () => inp.click());
    inp.addEventListener('change', () => {
      const f = inp.files[0];
      nama.textContent = f ? f.name : KOSONG;
      ui.classList.toggle('terpilih', !!f);
    });
  });

  // Tampilkan/sembunyikan berkas tambahan sesuai kategori pendaftar
  ['yatim', 'pindahan'].forEach(id =>
    $(id).addEventListener('change', () => {
      form.querySelectorAll(`[data-doc="${id}"]`).forEach(w => {
        const on = $(id).checked,
          i = w.querySelector('input');
        w.classList.toggle('d-none', !on);
        if (!on) {
          i.value = '';
          i.dispatchEvent(new Event('change'));
          i.classList.remove('is-invalid', 'is-valid');
        }
      });
    })
  );

  // ===== Jalur PSG / Non-PSG =====
  // PSG hanya terbuka untuk NIK Banten dan jurusan yang membuka PSG (atribut data-psg pada pilihan jurusan).
  // NIK Banten tetap boleh memilih Non-PSG. Aturan yang sama dicek ulang oleh server.
  const jalurInfo = $('jalurInfo');
  const selAsal = $('nik_asal'),
    selJur = $('jurusan'),
    selJalur = $('jalur');
  const optPsg = [...selJalur.options].find(o => o.value === 'PSG');
  const jurPsgOk = () => {
    const o = selJur.options[selJur.selectedIndex];
    return !!o && o.dataset.psg === '1';
  };
  const psgTersedia = () => selAsal.value === 'Banten' && !!selJur.value && jurPsgOk();
  let jalurAuto = false; // true jika "Non-PSG" terpilih otomatis (bukan pilihan pendaftar)
  function biayaNonPsg() {
    return CFG.wave ? `${CFG.wave.nama}: ${CFG.wave.biaya}` : 'sesuai gelombang yang berlaku';
  }
  function updateJalur() {
    const asal = selAsal.value,
      jur = selJur.value,
      ok = psgTersedia();
    optPsg.disabled = !ok;
    if (!ok && asal && jur) {
      selJalur.value = 'Non-PSG';
      jalurAuto = true;
    } else if (!ok && selJalur.value === 'PSG') {
      selJalur.value = '';
    } else if (ok && jalurAuto) {
      selJalur.value = '';
      jalurAuto = false;
    }
    if (selJalur.classList.contains('is-invalid') || selJalur.classList.contains('is-valid')) validate(selJalur);

    let kelas = 'alert-secondary',
      teks;
    if (!asal || !jur) {
      teks = 'Pilih asal NIK dan jurusan terlebih dahulu. Jalur PSG hanya terbuka untuk NIK Banten.';
    } else if (asal === 'Non-Banten') {
      kelas = 'alert-warning';
      teks = `<strong>Jalur Non-PSG - berbayar (${biayaNonPsg()}).</strong> Jalur PSG hanya untuk NIK Banten.`;
    } else if (!jurPsgOk()) {
      kelas = 'alert-warning';
      teks = `<strong>Jalur Non-PSG - berbayar (${biayaNonPsg()}).</strong> Jurusan ini selalu Non-PSG walaupun NIK Banten.`;
    } else if (selJalur.value === 'PSG') {
      kelas = 'alert-success';
      teks = '<strong>Jalur PSG (Program Sekolah Gratis) - gratis.</strong> Syarat PSG: NIK Banten.';
    } else if (selJalur.value === 'Non-PSG') {
      kelas = 'alert-warning';
      teks = `<strong>Jalur Non-PSG - berbayar (${biayaNonPsg()}).</strong> NIK Banten boleh memilih jalur ini.`;
    } else {
      teks = `NIK Banten dapat memilih jalur <strong>PSG (gratis)</strong> atau <strong>Non-PSG (berbayar, ${biayaNonPsg()})</strong>. Silakan pilih jalur pendaftaran.`;
    }
    jalurInfo.className = 'alert mb-0 small ' + kelas;
    jalurInfo.innerHTML = teks;
  }
  [selAsal, selJur].forEach(el => el.addEventListener('change', updateJalur));
  selJalur.addEventListener('change', () => {
    jalurAuto = false;
    updateJalur();
  });
  updateJalur();

  // ===== Kirim formulir =====
  // Jika semua kolom valid, formulir dikirim apa adanya (multipart) ke server; jika tidak, kirim dibatalkan.
  form.addEventListener('submit', e => {
    const bad = fields.filter(el => !validate(el));
    $('formErr').classList.toggle('d-none', bad.length === 0);
    if (bad.length) {
      e.preventDefault();
      (bad[0].type === 'file' ? bad[0].parentElement.querySelector('.file-ui button') : bad[0]).focus();
      return;
    }
    const btn = form.querySelector('button[type=submit]');
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Mengirim...';
    }
  });
});
