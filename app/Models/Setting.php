<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    /** Nilai bawaan untuk pengaturan yang baru ditambahkan (dipakai jika admin belum mengisinya). */
    public const DEFAULTS = [
        'receipt_title' => 'LEMBAR PENDAFTARAN DAN DAFTAR ULANG PPDB',
        'receipt_note' => 'Bawa lembar ini ke SMK Bahagia untuk daftar ulang. Lembar ini bukan jaminan diterima.',
    ];

    /** Cache per-request agar halaman tidak memanggil database berulang kali. */
    protected static ?array $memo = null;

    public static function all_map(): array
    {
        if (static::$memo === null) {
            try {
                static::$memo = static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                static::$memo = []; // tabel belum dimigrasi
            }
        }

        return static::$memo;
    }

    public static function get(string $key, $default = null)
    {
        $v = static::all_map()[$key] ?? null;

        return ($v === null || $v === '') ? ($default ?? (static::DEFAULTS[$key] ?? null)) : $v;
    }

    /** Bagian tahun pada nomor pendaftaran = seluruh "Tahun ajaran" (2027/2028 -> "2027/2028"). */
    public static function regYear(): string
    {
        preg_match_all('/\d{4}/', (string) static::get('ppdb_year', ''), $m);

        return $m[0] ? implode('/', $m[0]) : (string) now()->year;
    }

    /**
     * Nomor telepon (HP maupun telepon rumah/kantor) dari teks bebas menjadi tautan tel: agar bisa langsung ditelepon.
     * Hasil: [[tampilan, 'tel:+62...'], ...]. Boleh beberapa nomor, dipisah koma, & atau baris baru.
     */
    public static function phoneLinks(string $key): array
    {
        $text = (string) static::get($key, '');
        preg_match_all('/\(?(?:\+?62|0)[\d\s\-().]{6,16}\d/', $text, $m);
        $links = [];
        foreach ($m[0] as $raw) {
            $digits = preg_replace('/\D/', '', $raw);
            $digits = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
            $links[] = [trim($raw), 'tel:+' . $digits];
        }

        return $links;
    }

    /** Ambil alamat embed dari isian peta: boleh tempel kode <iframe ...> lengkap atau alamat src saja. */
    public static function cleanMapsInput(?string $v): ?string
    {
        $v = trim((string) $v);
        if (preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $v, $m)) {
            $v = html_entity_decode(trim($m[1]));
        }

        return $v === '' ? null : $v;
    }

    /** Alamat embed Google Maps yang aman dipasang di iframe, atau null. */
    public static function mapsEmbed(): ?string
    {
        $v = static::cleanMapsInput(static::get('school_maps'));

        return ($v && str_starts_with($v, 'https://www.google.com/maps/embed')) ? $v : null;
    }

    /** Link Google Maps biasa (untuk tombol "Buka di Google Maps"), atau null. */
    public static function mapsLink(): ?string
    {
        $v = static::cleanMapsInput(static::get('school_maps'));
        if ($v && !str_starts_with($v, 'https://www.google.com/maps/embed')
            && preg_match('~^https://(maps\.app\.goo\.gl|goo\.gl/maps|www\.google\.com/maps)~', $v)) {
            return $v;
        }

        return null;
    }

    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        static::$memo = null;
    }

    /** Pecah teks per baris menjadi array (dipakai untuk misi, tujuan, persyaratan). */
    public static function lines(string $key): array
    {
        $text = (string) static::get($key, '');

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }

    /**
     * Ambil nomor telepon/WhatsApp dari teks bebas (boleh beberapa nomor, dipisah koma, & atau baris baru)
     * dan ubah menjadi tautan wa.me. Hasil: [[tampilan, url], ...]. Kosong jika tidak ada nomor yang valid.
     */
    public static function waLinks(string $key): array
    {
        $text = (string) static::get($key, '');
        preg_match_all('/(?:\+?62|0)8[\d\s\-]{7,14}\d/', $text, $m);
        $links = [];
        foreach ($m[0] as $raw) {
            $digits = preg_replace('/\D/', '', $raw);
            $digits = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
            $links[] = [trim($raw), 'https://wa.me/' . $digits];
        }

        return $links;
    }

    /**
     * Definisi semua kolom pengaturan: key => [label, tipe, bantuan]
     * Satu kolom = satu nilai di database. Jika kolom tampil di beberapa halaman/tab,
     * mengubahnya di mana saja otomatis mengubah semua tempat lain.
     */
    public const FIELDS = [
        'school_name' => ['Nama sekolah', 'text'],
        'school_npsn' => ['NPSN', 'text'],
        'school_founded' => ['Tahun berdiri', 'text'],
        'school_accreditation' => ['Akreditasi', 'text'],
        'school_principal' => ['Nama kepala sekolah', 'text'],
        'school_about' => ['Tentang kami', 'textarea'],
        'school_address' => ['Alamat sekolah', 'textarea'],
        'school_phone' => ['Telepon', 'text', 'Boleh lebih dari satu nomor, pisahkan dengan tanda & atau koma. Nomor otomatis bisa diklik untuk menelepon.'],
        'school_email' => ['Email', 'text'],
        'school_hours' => ['Jam operasional', 'textarea', 'Boleh lebih dari satu baris'],
        'school_instagram' => ['Link Instagram', 'text', 'Isi alamat lengkap, contoh: https://instagram.com/akunsekolah'],
        'school_facebook' => ['Link Facebook', 'text'],
        'school_youtube' => ['Link YouTube', 'text'],
        'school_maps' => ['Peta Google Maps', 'textarea', 'Google Maps > Bagikan > Sematkan peta > Salin HTML, lalu tempel seluruhnya di sini (boleh juga isi src="..." saja). Link biasa (maps.app.goo.gl) tidak bisa jadi peta, tapi akan tampil sebagai tombol "Buka di Google Maps".'],
        'principal_photo' => ['Foto kepala sekolah', 'image'],
        'principal_greeting' => ['Teks sambutan', 'textarea'],
        'school_vision' => ['Visi', 'textarea'],
        'school_mission' => ['Misi', 'textarea', 'Satu misi per baris'],
        'school_goals' => ['Tujuan pendidikan', 'textarea', 'Satu tujuan per baris'],
        'ppdb_open' => ['Pendaftaran online dibuka', 'checkbox', 'Hilangkan centang untuk menutup formulir pendaftaran'],
        'ppdb_year' => ['Tahun ajaran', 'text', 'Contoh: 2026/2027. Seluruh tahun ajaran dipakai pada nomor pendaftaran, mis. PPDB-2027/2028-0001'],
        'receipt_title' => ['Judul lembar pendaftaran', 'text', 'Judul pada lembar yang di-download pendaftar'],
        'receipt_note' => ['Catatan di bawah lembar pendaftaran', 'textarea', 'Tulisan kecil di bagian bawah lembar'],
        'ppdb_requirements' => ['Syarat umum', 'textarea', 'Satu syarat per baris'],
        'ppdb_documents' => ['Daftar berkas yang diunggah', 'textarea', 'Satu berkas per baris'],
        'ppdb_contact_name' => ['Nama panitia PPDB', 'text'],
        'ppdb_contact_wa' => ['WhatsApp panitia', 'text', 'Boleh lebih dari satu nomor, pisahkan dengan tanda & atau koma. Contoh: 085717449522 & 081908425090'],
        'ppdb_contact_email' => ['Email panitia', 'text'],
        'ppdb_contact_hours' => ['Jam layanan panitia', 'textarea', 'Satu jadwal per baris, contoh: Pendaftaran di sekolah: Senin - Jumat, 07.00 - 13.00 WIB'],
    ];

    /** Tab pada halaman Pengaturan: slug => [judul, ikon, penjelasan, [bagian => [key, ...]], catatan "diatur di menu lain"] */
    public const TABS = [
        'beranda' => ['Beranda', 'bi-house', 'Teks yang tampil di halaman depan website.', [
            'Sambutan Kepala Sekolah' => ['school_principal', 'principal_photo', 'principal_greeting'],
            'Judul & Tahun Ajaran' => ['school_name', 'ppdb_year'],
        ], 'Slider/banner diatur di menu Konten Website → Slider. Jurusan, kegiatan, dan berita juga di menu Konten Website.'],
        'profil' => ['Profil Sekolah', 'bi-building', 'Teks pada halaman Profil Sekolah.', [
            'Identitas' => ['school_name', 'school_npsn', 'school_founded', 'school_accreditation', 'school_principal', 'school_address'],
            'Tentang, Visi, Misi' => ['school_about', 'school_vision', 'school_mission', 'school_goals'],
        ], 'Guru & pengurus yayasan diatur di menu Konten Website → Guru & Pengurus Yayasan.'],
        'kontak' => ['Kontak & Media Sosial', 'bi-telephone', 'Alamat, telepon, dan media sosial. Juga tampil di footer (bagian bawah) semua halaman.', [
            'Kontak Sekolah' => ['school_address', 'school_phone', 'school_email', 'school_hours'],
            'Media Sosial & Peta' => ['school_instagram', 'school_facebook', 'school_youtube', 'school_maps'],
        ], null],
        'ppdb' => ['PPDB', 'bi-person-plus', 'Halaman pendaftaran dan lembar bukti pendaftaran.', [
            'Buka / Tutup & Tahun Ajaran' => ['ppdb_open', 'ppdb_year'],
            'Syarat & Berkas' => ['ppdb_requirements', 'ppdb_documents'],
            'Kontak Panitia' => ['ppdb_contact_name', 'ppdb_contact_wa', 'ppdb_contact_email', 'ppdb_contact_hours'],
            'Lembar Pendaftaran (PDF)' => ['receipt_title', 'receipt_note'],
        ], 'Tanggal gelombang dan biaya diatur di menu PPDB → Gelombang & Biaya.'],
    ];

    /** Tempat kolom tampil (untuk keterangan "Juga tampil di" di admin). */
    public const USED_IN = [
        'school_name' => 'Semua halaman, footer, lembar PPDB',
        'school_principal' => 'Beranda, Profil Sekolah',
        'school_address' => 'Profil Sekolah, Kontak, footer, lembar PPDB',
        'school_phone' => 'Kontak, footer',
        'school_email' => 'Kontak, footer',
        'school_instagram' => 'Kontak, footer',
        'school_facebook' => 'Kontak, footer',
        'school_youtube' => 'Kontak, footer',
        'ppdb_year' => 'Beranda, halaman PPDB, nomor pendaftaran',
    ];

    /** Semua key milik sebuah tab. */
    public static function tabKeys(string $tab): array
    {
        return array_values(array_unique(array_merge(...array_values(static::TABS[$tab][3]))));
    }
}
