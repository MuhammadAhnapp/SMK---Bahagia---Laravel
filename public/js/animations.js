/* animations.js - animasi muncul saat scroll, bayangan navbar, dan hitung mundur angka. Tanpa library tambahan. */
document.addEventListener('DOMContentLoaded', () => {
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Navbar: bayangan lebih tegas setelah halaman digulir
  const nav = document.querySelector('.navbar-main');
  if (nav) {
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  if (reduce || !('IntersectionObserver' in window)) return;

  // Elemen yang dianimasikan: judul bagian, kartu, fitur, langkah, galeri, kotak jalur
  const targets = document.querySelectorAll(
    'main .sec-head, main .card:not(fieldset), main .feature, main .step, main .gallery-item, main .jalur-box, ' +
      'main .table-responsive, main .goal li, main .ratio, main #sambutan img'
  );
  const io = new IntersectionObserver(
    entries =>
      entries.forEach(e => {
        if (e.isIntersecting) {
          const el = e.target;
          el.classList.add('in');
          io.unobserve(el);
          // Setelah selesai muncul, lepas kelas "reveal" agar efek hover kartu/tombol berfungsi normal
          setTimeout(() => {
            el.classList.remove('reveal', 'reveal-left', 'reveal-right', 'reveal-zoom');
            el.style.removeProperty('--d');
          }, 1500);
        }
      }),
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );

  targets.forEach(el => {
    // Jangan animasikan elemen di dalam lembar cetak atau formulir PPDB
    if (el.closest('.print-sheet, #formPpdb, .modal')) return;
    el.classList.add('reveal');
    if (el.matches('#sambutan img')) el.classList.add('reveal-left');
    else if (el.matches('.gallery-item')) el.classList.add('reveal-zoom');
    // Jeda bertahap antar saudara sekolom agar muncul berurutan
    const siblings = el.parentElement ? [...el.parentElement.children].filter(c => c.tagName === el.tagName || c.matches('[class*=col]')) : [];
    const idx = Math.max(0, siblings.indexOf(el));
    el.style.setProperty('--d', Math.min(idx, 6) * 0.09 + 's');
    io.observe(el);
  });
});
