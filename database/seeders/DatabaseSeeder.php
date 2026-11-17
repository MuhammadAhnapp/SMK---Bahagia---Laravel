<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Facility;
use App\Models\GalleryPhoto;
use App\Models\Major;
use App\Models\News;
use App\Models\RegistrationWave;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Mengisi database dengan konten awal dari frontend (teks & foto bawaan di public/assets).
 * Aman dijalankan berulang: data yang sudah ada tidak ditimpa/digandakan.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();
        $this->settings();
        $this->fillIfEmpty(Slider::class, $this->sliders());
        $this->fillIfEmpty(Major::class, $this->majors());
        $this->fillIfEmpty(Facility::class, $this->facilities());
        $this->fillIfEmpty(Activity::class, $this->activities());
        $this->fillIfEmpty(Staff::class, $this->staff());
        $this->fillIfEmpty(GalleryPhoto::class, $this->gallery());
        $this->news();
        $this->waves();
    }

    protected function fillIfEmpty(string $model, array $rows): void
    {
        if ($model::count() === 0) {
            foreach ($rows as $row) {
                $model::create($row);
            }
        }
    }

    protected function admin(): void
    {
        if (!User::where('username', 'admin')->exists()) {
            $u = new User();
            // GANTI password ini setelah login pertama (menu Admin > Akun)
            $u->forceFill([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@smkbahagia.test',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
            ])->save();
        }
    }

    protected function settings(): void
    {
        $defaults = [
            'school_name' => 'SMK Bahagia',
            'school_npsn' => '69755453',
            'school_founded' => '2008',
            'school_accreditation' => 'B',
            'school_principal' => 'Heri, S.E., Gr., M.Pd.',
            'school_about' => 'Sekolah kami menyediakan lingkungan belajar yang nyaman dengan fasilitas yang baik, kurikulum merdeka, dan guru berpengalaman untuk mendukung perkembangan akademik dan karakter siswa.',
            'school_address' => 'JL. KANTOR KELURAHAN PONDOK JAYA NO.46, Kec. Pondok Aren, Kota Tangerang Selatan, Prov. Banten',
            'school_phone' => '0822210772093',
            'school_email' => 'bahagiasmk.jaya04@gmail.com',
            'school_hours' => 'Senin - Jumat, 07.00 - 15.00 WIB',
            'school_instagram' => '',
            'school_facebook' => '',
            'school_youtube' => '',
            'school_maps' => 'https://www.google.com/maps?q=JL.+Kantor+Kelurahan+Pondok+Jaya+No.46,+Pondok+Aren,+Tangerang+Selatan,+Banten&output=embed',
            'principal_greeting' => 'Assalamualaikum warahmatullahi wabarakatuh. [Tulis sambutan asli kepala sekolah di sini.]',
            'school_vision' => 'Menghasilkan lulusan yang disiplin, berilmu pengetahuan, berakhlak mulia, berjiwa wirausaha, berwawasan luas, dan berdaya saing tinggi di tengah masyarakat yang multicurtular.',
            'school_mission' => '[Misi 1]
[Misi 2]
[Misi 3]
[Misi 4]',
            'school_goals' => '[Tujuan 1: lulusan kompeten sesuai standar industri]
[Tujuan 2: lulusan berkarakter dan beretika]
[Tujuan 3: lulusan mampu berwirausaha atau melanjutkan studi]',
            'ppdb_open' => '1',
            'ppdb_year' => '2026/2027',
            'ppdb_requirements' => 'Lulusan SMP/MTs atau sederajat
Usia maksimal [BATAS USIA] tahun
Sehat jasmani dan rohani',
            'ppdb_documents' => 'Foto siswa (pas foto)
Formulir pendaftaran yang sudah diisi
Kartu Keluarga (KK)
Akta kelahiran
Ijazah SMP/MTs atau Surat Keterangan Lulus
Surat kematian orang tua (khusus anak yatim)
Surat mutasi (khusus siswa pindahan)
Surat Keterangan Berkelakuan Baik/SKBB (khusus siswa pindahan)
Surat Keterangan Tidak Mampu/SKTM (opsional)',
            'ppdb_contact_name' => '[NAMA PANITIA PPDB]',
            'ppdb_contact_wa' => '[NOMOR WHATSAPP PANITIA]',
            'ppdb_contact_email' => '[EMAIL PANITIA]',
            'ppdb_contact_hours' => 'Senin - Jumat, 08.00 - 15.00 WIB',
        ];

        foreach ($defaults as $key => $value) {
            if (!Setting::where('key', $key)->exists()) {
                Setting::put($key, $value);
            }
        }
    }

    protected function sliders(): array
    {
        return [
            [
                'badge' => 'Sejak 2008',
                'title' => 'Mencetak Lulusan Terampil, Berkarakter, dan Siap Kerja',
                'subtitle' => 'SMK Bahagia membekali siswa dengan keahlian praktis dan sikap profesional untuk bekerja, berwirausaha, atau melanjutkan pendidikan.',
                'image' => 'assets/images/slider/slide-1.jpg',
                'button_text' => 'Profil Sekolah',
                'button_url' => '/profil',
                'button2_text' => 'Daftar PPDB',
                'button2_url' => '/ppdb',
                'sort_order' => 1,
            ],
            [
                'badge' => null,
                'title' => 'Berkarya Lewat Seni dan Budaya',
                'subtitle' => null,
                'image' => 'assets/images/slider/slide-2.jpg',
                'button_text' => null,
                'button_url' => null,
                'button2_text' => null,
                'button2_url' => null,
                'sort_order' => 2,
            ],
            [
                'badge' => null,
                'title' => 'Lingkungan Belajar yang Nyaman',
                'subtitle' => null,
                'image' => 'assets/images/slider/slide-3.jpg',
                'button_text' => null,
                'button_url' => null,
                'button2_text' => null,
                'button2_url' => null,
                'sort_order' => 3,
            ],
            [
                'badge' => null,
                'title' => 'Perpustakaan untuk Menumbuhkan Minat Baca',
                'subtitle' => null,
                'image' => 'assets/images/slider/slide-4.jpg',
                'button_text' => null,
                'button_url' => null,
                'button2_text' => null,
                'button2_url' => null,
                'sort_order' => 4,
            ],
            [
                'badge' => null,
                'title' => 'Kegiatan Kebersamaan Seluruh Siswa',
                'subtitle' => null,
                'image' => 'assets/images/slider/slide-5.jpg',
                'button_text' => null,
                'button_url' => null,
                'button2_text' => null,
                'button2_url' => null,
                'sort_order' => 5,
            ],
        ];
    }

    protected function majors(): array
    {
        $rows = [
            [
                'name' => 'Akuntansi Keuangan dan Lembaga',
                'description' => 'Mempelajari pencatatan transaksi, penyusunan laporan keuangan, perpajakan, dan penggunaan aplikasi akuntansi.',
                'prospects' => 'Staf akuntansi dan keuangan
Staf administrasi perpajakan
Staf keuangan di lembaga atau perusahaan',
                'image' => 'assets/images/jurusan-2.jpg',
                'psg_available' => true,
                'quota' => 36,
                'sort_order' => 1,
            ],
            [
                'name' => 'Manajemen Perkantoran dan Layanan Bisnis',
                'description' => 'Mempelajari administrasi perkantoran, kearsipan, korespondensi, dan pelayanan pelanggan.',
                'prospects' => 'Staf administrasi atau sekretaris
Customer service
Staf kearsipan dan pelayanan publik',
                'image' => 'assets/images/jurusan-1.jpg',
                'psg_available' => true,
                'quota' => 36,
                'sort_order' => 2,
            ],
            [
                'name' => 'Bisnis Daring dan Pemasaran',
                'description' => 'Mempelajari pemasaran, penjualan online, pengelolaan toko daring, dan pembuatan konten promosi.',
                'prospects' => 'Admin marketplace atau e-commerce
Staf digital marketing
Wirausaha bisnis daring',
                'image' => 'assets/images/jurusan-3.jpg',
                'psg_available' => false,
                'quota' => 36,
                'sort_order' => 3,
            ],
        ];
        return $rows;
    }

    protected function facilities(): array
    {
        return [
            [
                'name' => 'Lapangan',
                'description' => 'Area terbuka untuk olahraga, upacara, dan kegiatan siswa.',
                'image' => 'assets/images/fasilitas-lapang.jpg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Gedung',
                'description' => 'Gedung sekolah untuk kegiatan belajar mengajar dan administrasi.',
                'image' => 'assets/images/fasilitas-gedung.jpg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Perpustakaan',
                'description' => 'Koleksi buku referensi dan ruang baca yang nyaman.',
                'image' => 'assets/images/fasilitas-perpustakaan.jpg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Lab Komputer',
                'description' => 'Perangkat komputer untuk praktik pembelajaran.',
                'image' => 'assets/images/fasilitas-lab-komputer.jpg',
                'sort_order' => 4,
            ],
            [
                'name' => 'Kantin',
                'description' => 'Tempat siswa dan guru menikmati makanan dan minuman.',
                'image' => null,
                'sort_order' => 5,
            ],
            [
                'name' => 'Parkiran',
                'description' => 'Area parkir kendaraan siswa, guru, dan tamu.',
                'image' => null,
                'sort_order' => 6,
            ],
        ];
    }

    protected function activities(): array
    {
        return [
            [
                'type' => 'ekstrakurikuler',
                'name' => 'Tari Ratoh Jaroe',
                'description' => 'Kegiatan seni tari tradisional yang bertujuan melestarikan budaya Indonesia, melatih kekompakan, serta mengembangkan kreativitas dan rasa percaya diri siswa melalui gerakan tari yang dinamis.',
                'sort_order' => 1,
            ],
            [
                'type' => 'ekstrakurikuler',
                'name' => 'Futsal',
                'description' => 'Ekstrakurikuler olahraga yang mengembangkan kemampuan bermain futsal, meningkatkan kebugaran jasmani, serta menanamkan nilai sportivitas, disiplin, dan kerja sama tim.',
                'sort_order' => 2,
            ],
            [
                'type' => 'ekstrakurikuler',
                'name' => 'Hadroh',
                'description' => 'Kegiatan seni musik Islami yang mengembangkan kemampuan siswa dalam memainkan alat musik rebana serta melantunkan shalawat sebagai bentuk kecintaan kepada Nabi Muhammad SAW.',
                'sort_order' => 3,
            ],
            [
                'type' => 'ekstrakurikuler',
                'name' => 'Tahsin',
                'description' => 'Kegiatan pembelajaran membaca Al-Qur\'an dengan baik dan benar sesuai kaidah tajwid. Ekstrakurikuler ini bertujuan meningkatkan kemampuan membaca Al-Qur\'an serta memperkuat nilai-nilai keislaman.',
                'sort_order' => 4,
            ],
            [
                'type' => 'ekstrakurikuler',
                'name' => 'Pramuka',
                'description' => 'Kegiatan kepanduan yang membentuk karakter siswa agar lebih mandiri, disiplin, bertanggung jawab, dan memiliki jiwa kepemimpinan melalui berbagai aktivitas edukatif dan keterampilan kepramukaan.',
                'sort_order' => 5,
            ],
            [
                'type' => 'ekstrakurikuler',
                'name' => 'Tapak Suci',
                'description' => 'Ekstrakurikuler seni bela diri yang melatih kemampuan bela diri, ketangkasan, dan kekuatan fisik sekaligus membentuk karakter siswa yang disiplin, tangguh, serta menjunjung tinggi nilai-nilai sportivitas.',
                'sort_order' => 6,
            ],
            [
                'type' => 'organisasi',
                'name' => 'OSIS',
                'description' => 'OSIS merupakan organisasi resmi siswa yang menjadi wadah untuk mengembangkan kemampuan kepemimpinan, kreativitas, dan tanggung jawab. OSIS berperan dalam merencanakan serta menyelenggarakan berbagai kegiatan dan program sekolah.',
                'sort_order' => 1,
            ],
            [
                'type' => 'organisasi',
                'name' => 'MPK',
                'description' => 'MPK merupakan organisasi perwakilan siswa dari setiap kelas yang bertugas menyalurkan aspirasi, memberikan masukan, serta mengawasi kinerja OSIS. MPK menjadi wadah bagi siswa untuk belajar demokrasi, komunikasi, dan tanggung jawab organisasi.',
                'sort_order' => 2,
            ],
            [
                'type' => 'budaya',
                'name' => 'Disiplin dan Etika',
                'description' => 'SMK Bahagia menerapkan budaya disiplin dan etika dalam setiap kegiatan sekolah. Seluruh siswa dibiasakan untuk datang tepat waktu, menaati peraturan, menghormati guru, serta menjaga sikap sopan santun dalam kehidupan sehari-hari.',
                'sort_order' => 1,
            ],
            [
                'type' => 'budaya',
                'name' => 'Budaya Kerja',
                'description' => 'SMK Bahagia membangun budaya kerja yang mengutamakan tanggung jawab, kerja sama, dan profesionalisme. Siswa didorong untuk memiliki sikap mandiri, kreatif, serta mampu bekerja sama dalam menyelesaikan tugas sebagai bekal menghadapi dunia kerja.',
                'sort_order' => 2,
            ],
            [
                'type' => 'budaya',
                'name' => 'Lingkungan Bersih dan Aman',
                'description' => 'SMK Bahagia berkomitmen menciptakan lingkungan sekolah yang bersih, nyaman, dan aman bagi seluruh warga sekolah. Melalui kebiasaan menjaga kebersihan, merawat fasilitas, serta saling menghargai, sekolah menjadi tempat yang mendukung kegiatan belajar mengajar secara optimal.',
                'sort_order' => 3,
            ],
            ['type' => 'akademik', 'name' => 'Praktik kompetensi keahlian', 'description' => null, 'sort_order' => 1],
            ['type' => 'akademik', 'name' => 'Uji kompetensi', 'description' => null, 'sort_order' => 2],
            ['type' => 'akademik', 'name' => 'Praktik kerja lapangan', 'description' => null, 'sort_order' => 3],
            ['type' => 'nonakademik', 'name' => 'Peringatan hari besar', 'description' => null, 'sort_order' => 1],
            ['type' => 'nonakademik', 'name' => 'Pekan olahraga dan seni', 'description' => null, 'sort_order' => 2],
            ['type' => 'nonakademik', 'name' => 'Bakti sosial', 'description' => null, 'sort_order' => 3],
            [
                'type' => 'keunggulan',
                'name' => 'Praktik Industri',
                'description' => 'Pembelajaran berbasis praktik sesuai kebutuhan dunia kerja.',
                'icon' => 'bi-tools',
                'sort_order' => 1,
            ],
            [
                'type' => 'keunggulan',
                'name' => 'Guru Kompeten',
                'description' => 'Pendidik yang berpengalaman di bidangnya.',
                'icon' => 'bi-people',
                'sort_order' => 2,
            ],
            [
                'type' => 'keunggulan',
                'name' => 'Fasilitas Memadai',
                'description' => 'Ruang praktik dan laboratorium yang lengkap.',
                'icon' => 'bi-building',
                'sort_order' => 3,
            ],
            [
                'type' => 'keunggulan',
                'name' => 'Siap Kerja',
                'description' => 'Program PKL dan kerja sama dengan dunia usaha.',
                'icon' => 'bi-briefcase',
                'sort_order' => 4,
            ],
        ];
    }

    protected function staff(): array
    {
        return [
            [
                'name' => 'Drs. H. Djamhari, M.M.',
                'position' => 'Pengurus Yayasan Islam Al-Sa\'adah',
                'group' => 'Yayasan',
                'photo' => null,
                'sort_order' => 1,
            ],
            [
                'name' => 'Drs. H. Abdul Karim Jafar, M.M.',
                'position' => 'Pengurus Yayasan Islam Al-Sa\'adah',
                'group' => 'Yayasan',
                'photo' => null,
                'sort_order' => 2,
            ],
            [
                'name' => 'Heri, S.E., Gr., M.Pd.',
                'position' => 'Kepala Sekolah SMK Bahagia',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 3,
            ],
            [
                'name' => 'Childa, S.E., Gr.',
                'position' => 'Wakil Kepala Kurikulum',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'Firza Nurfazriah, S.Pd., Gr.',
                'position' => 'Wakil Kepala Kesiswaan',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 5,
            ],
            [
                'name' => 'Asih Rezeki, S.Ag., Gr.',
                'position' => 'Bendahara SMK Bahagia',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 6,
            ],
            [
                'name' => 'Armi Seprina, S.Pd., Gr.',
                'position' => 'Kepala Program Akuntansi Keuangan dan Lembaga',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 7,
            ],
            [
                'name' => 'Mardalih, S.Pd., Gr.',
                'position' => 'Kepala Program Manajemen Perkantoran dan Layanan Bisnis',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 8,
            ],
            [
                'name' => 'M. Hafidz Khorudin, S.T.',
                'position' => 'Operator Sekolah',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 9,
            ],
            [
                'name' => 'Rizha Akbar, S.Pd., Gr.',
                'position' => 'Guru PKKWU',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 10,
            ],
            [
                'name' => 'Iwan Maulana, S.Kom., Gr.',
                'position' => 'Guru Informatika',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 11,
            ],
            [
                'name' => 'Eka Susanti, S.Pd., Gr.',
                'position' => 'Guru Bahasa Jepang',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 12,
            ],
            [
                'name' => 'Atika, M.Pd.',
                'position' => 'Guru Sejarah Indonesia',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 13,
            ],
            [
                'name' => 'Imawan Susanto, S.H., M.H.',
                'position' => 'Guru PKN',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 14,
            ],
            [
                'name' => 'Sri Sumiyati, S.Pd., Gr.',
                'position' => 'Guru IPAS',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 15,
            ],
            [
                'name' => 'Adi Ersa, A.Md.',
                'position' => 'Guru Teknologi Perkantoran',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 16,
            ],
            [
                'name' => 'Ina Ririn Fitria, S.E., Gr.',
                'position' => 'Guru Produktif Akuntansi Keuangan dan Lembaga',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 17,
            ],
            [
                'name' => 'Nailie Izzah, S.Pd., Gr., M.Pd.',
                'position' => 'Guru Matematika',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 18,
            ],
            [
                'name' => 'Angga Andriyadi, S.Pd., Gr.',
                'position' => 'Guru Bahasa Inggris',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 19,
            ],
            [
                'name' => 'Tiwi Dwi Yanti, S.Ak',
                'position' => 'Guru Produktif Akuntansi Keuangan dan Lembaga',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 20,
            ],
            [
                'name' => 'Intan Putri Sofyani, S.Mat.',
                'position' => 'Guru Matematika',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 21,
            ],
            [
                'name' => 'M. Fajar Nur Fikri, S.Pd.',
                'position' => 'Guru Pendidikan Agama Islam',
                'group' => 'Guru',
                'photo' => null,
                'sort_order' => 22,
            ],
        ];
    }

    protected function gallery(): array
    {
        $files = [
            'assets/images/kegiatan-1.jpg',
            'assets/images/kegiatan-2.jpg',
            'assets/images/kegiatan-3.jpg',
            'assets/images/kegiatan-4.jpg',
            'assets/images/kegiatan-5.jpg',
            'assets/images/kegiatan-6.jpg',
            'assets/images/kegiatan-7.jpg',
            'assets/images/kegiatan-8.jpg',
        ];
        $rows = [];
        foreach ($files as $i => $f) {
            $rows[] = ['image' => $f, 'caption' => 'Dokumentasi kegiatan sekolah ' . ($i + 1), 'sort_order' => $i + 1];
        }
        return $rows;
    }

    protected function news(): void
    {
        if (News::count() > 0) {
            return;
        }
        $rows = [
            [
                'title' => 'Pendaftaran Peserta Didik Baru Segera Dibuka',
                'category' => 'Pengumuman',
                'excerpt' => 'Informasi jadwal dan alur pendaftaran peserta didik baru.',
            ],
            [
                'title' => 'Siswa Meraih Juara Lomba Kompetensi',
                'category' => 'Prestasi',
                'excerpt' => 'Siswa SMK Bahagia mengikuti lomba kompetensi tingkat daerah.',
            ],
            [
                'title' => 'Kunjungan Industri Kelas XI',
                'category' => 'Kegiatan',
                'excerpt' => 'Siswa belajar langsung di dunia usaha dan dunia industri.',
            ],
            [
                'title' => 'Pelaksanaan Praktik Kerja Lapangan',
                'category' => 'Pengumuman',
                'excerpt' => 'Informasi pelaksanaan PKL bagi siswa kelas XI.',
            ],
            [
                'title' => 'Peringatan Hari Besar Nasional',
                'category' => 'Kegiatan',
                'excerpt' => 'Upacara dan rangkaian lomba memeriahkan hari besar nasional.',
            ],
            [
                'title' => 'Workshop Kewirausahaan Siswa',
                'category' => 'Kegiatan',
                'excerpt' => 'Siswa belajar merancang produk dan memasarkannya.',
            ],
        ];
        foreach ($rows as $i => $r) {
            News::create([
                'title' => $r['title'],
                'slug' => Str::slug($r['title']),
                'category' => $r['category'],
                'excerpt' => $r['excerpt'],
                'content' => $r['excerpt'],
                'published_at' => now()->subDays($i * 3),
                'is_published' => true,
            ]);
        }
    }

    protected function waves(): void
    {
        if (RegistrationWave::count() > 0) {
            return;
        }
        $rows = [
            ['name' => 'Gelombang 1', 'period_label' => 'November - Januari', 'start_date' => '2026-11-01', 'end_date' => '2027-01-31', 'fee' => 2600000],
            ['name' => 'Gelombang 2', 'period_label' => 'Februari - April', 'start_date' => '2027-02-01', 'end_date' => '2027-04-30', 'fee' => 2800000],
            ['name' => 'Gelombang 3', 'period_label' => 'Mei - Juli', 'start_date' => '2027-05-01', 'end_date' => '2027-07-31', 'fee' => 3000000],
        ];
        foreach ($rows as $r) {
            RegistrationWave::create($r);
        }
    }
}
