/* script.js - interaksi website profil sekolah */
document.addEventListener('DOMContentLoaded', () => {
  // Tahun otomatis di footer
  const y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();

  // Tombol kembali ke atas
  const toTop = document.getElementById('toTop');
  if (toTop) {
    window.addEventListener('scroll', () => toTop.classList.toggle('show', window.scrollY > 300));
    toTop.addEventListener('click', () => window.scrollTo({ top: 0 }));
  }

  // Galeri: lightbox sederhana memakai modal Bootstrap
  const lb = document.getElementById('lightbox');
  if (lb) {
    const lbModal = new bootstrap.Modal(lb);
    document.querySelectorAll('.gallery-item').forEach(it => {
      it.addEventListener('click', () => {
        document.getElementById('lightboxImg').src = it.dataset.src;
        lbModal.show();
      });
    });
  }

  // Formulir kontak: validasi di browser; jika valid, formulir dikirim ke server (Laravel)
  const form = document.getElementById('contactForm');
  if (form) {
    const pesan = {
      nama: 'Nama wajib diisi.',
      email: 'Masukkan alamat email yang valid, contoh: nama@email.com.',
      subjek: 'Subjek wajib diisi.',
      pesan: 'Pesan wajib diisi (minimal 10 karakter).'
    };
    const cek = el => {
      let ok = el.value.trim() !== '' && el.checkValidity();
      if (el.id === 'pesan') ok = ok && el.value.trim().length >= 10;
      el.classList.toggle('is-invalid', !ok);
      el.classList.toggle('is-valid', ok);
      const fb = el.nextElementSibling;
      if (fb && fb.classList.contains('invalid-feedback')) fb.textContent = pesan[el.id] || '';
      return ok;
    };
    const fields = [...form.querySelectorAll('input[name]:not([type=hidden]),textarea')];
    fields.forEach(el => el.addEventListener('blur', () => cek(el)));
    form.addEventListener('submit', e => {
      const bad = fields.filter(el => !cek(el));
      if (bad.length) {
        e.preventDefault();
        bad[0].focus();
      }
    });
  }
});
