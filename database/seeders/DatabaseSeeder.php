<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $author = $this->adminUser();

        $programs = $this->seedPrograms();
        $this->seedPracticeSites($programs);
        $this->seedPages();
        $this->seedPosts($author);
        $this->seedSlides();
        $this->seedFacilities();
        $this->seedTestimonials();
        $this->seedLinks();
    }

    private function adminUser(): User
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email && $password) {
            return User::updateOrCreate(
                ['email' => $email],
                ['name' => 'Administrator', 'role' => 'admin', 'password' => Hash::make($password)]
            );
        }

        $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD belum diatur; memakai pengguna redaksi contoh sebagai penulis.');

        return User::updateOrCreate(
            ['email' => 'redaksi@example.com'],
            ['name' => 'Redaksi Kampus', 'role' => 'editor', 'password' => Hash::make(Str::random(32))]
        );
    }

    /** @return array<string, StudyProgram> */
    private function seedPrograms(): array
    {
        $data = [
            ['s1-keperawatan', 'S1 Ilmu Keperawatan', 'S1 Keperawatan', 'S1-KEP', 'medical_services', 'Pendidikan keperawatan berbasis bukti dengan rotasi klinik intensif di rumah sakit pendidikan mitra.', ['Keperawatan Medikal Bedah', 'Keperawatan Gawat Darurat', 'Keperawatan Intensif'], ['Perawat Rumah Sakit', 'Perawat IGD & ICU']],
            ['profesi-ners', 'Pendidikan Profesi Ners', 'Profesi Ners', 'PROF-NERS', 'stethoscope', 'Program profesi untuk mengintegrasikan kompetensi akademik dan klinik melalui praktik profesional.', ['Manajemen Keperawatan', 'Keperawatan Gerontik', 'Rehabilitasi Medik'], ['Ners Profesional', 'Kepala Ruangan']],
            ['d3-kebidanan', 'D3 Kebidanan', 'D3 Kebidanan', 'D3-KEB', 'pregnant_woman', 'Pendidikan kebidanan vokasional dengan praktik asuhan persalinan, nifas, dan neonatologi.', ['Asuhan Persalinan', 'Asuhan Nifas & Neonatus', 'Pelayanan KIA/KB'], ['Bidan Rumah Sakit', 'Bidan Puskesmas']],
            ['s1-farmasi', 'S1 Farmasi', 'S1 Farmasi', 'S1-FAR', 'science', 'Pendidikan kefarmasian klinis dan komunitas melalui praktik di instalasi farmasi mitra.', ['Farmasi Klinis', 'Manajemen Instalasi Farmasi', 'Pelayanan Informasi Obat'], ['Apoteker Rumah Sakit', 'Apoteker Komunitas']],
        ];

        $programs = [];
        foreach ($data as $i => [$slug, $name, $short, $code, $icon, $desc, $comps, $careers]) {
            $programs[$slug] = StudyProgram::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'short_name' => $short, 'code' => $code, 'icon' => $icon,
                'description' => $desc, 'competencies' => $comps, 'careers' => $careers,
                'sort_order' => $i, 'is_active' => true,
            ]);
        }

        return $programs;
    }

    /** @param array<string, StudyProgram> $programs */
    private function seedPracticeSites(array $programs): void
    {
        $data = [
            ['rs-harapan-nusantara-surabaya', 'RS Harapan Nusantara Surabaya', 'TIPE A', 'RS Pendidikan', 'Surabaya, Jawa Timur', 36, '2028-12-01', ['IGD', 'ICU', 'Bedah Umum', 'Anak'], ['s1-keperawatan', 'profesi-ners'], 'Pusat rotasi keperawatan medikal bedah, gawat darurat, dan perawatan intensif.'],
            ['rsia-bunda-kasih-surabaya', 'RSIA Bunda Kasih Surabaya', 'RSIA', 'RS Ibu & Anak', 'Surabaya Timur', 24, '2029-08-01', ['Kamar Bersalin', 'Poli KIA', 'NICU'], ['d3-kebidanan', 's1-keperawatan'], 'Asuhan kebidanan komprehensif, persalinan, nifas, dan neonatologi.'],
            ['rs-umum-cakra-husada', 'RS Umum Cakra Husada', 'TIPE B', 'RS Umum', 'Sukolilo, Surabaya', 18, '2027-10-01', ['Depo Rawat Jalan', 'Gudang Farmasi', 'PIO'], ['s1-farmasi'], 'Praktik farmasi klinis dan konseling terapi obat pasien rawat inap.'],
            ['puskesmas-sukamaju-surabaya', 'Puskesmas Sukamaju Surabaya', 'PUSKESMAS', 'Layanan Primer', 'Wonokromo, Surabaya', 28, '2028-05-01', ['Poli Umum', 'KIA/KB', 'Posyandu Binaan'], ['d3-kebidanan', 'profesi-ners'], 'Pelayanan kesehatan primer dan keperawatan komunitas keluarga.'],
            ['rs-bhakti-karya-sidoarjo', 'RS Bhakti Karya Sidoarjo', 'TIPE B', 'RS Umum', 'Kabupaten Sidoarjo', 30, '2029-01-01', ['Penyakit Dalam', 'Geriatri', 'Manajemen Bangsal'], ['profesi-ners', 's1-keperawatan'], 'Manajemen keperawatan bangsal, gerontik, dan rehabilitasi medik.'],
            ['apotek-pendidikan-sehat-farma', 'Apotek Pendidikan Sehat Farma', 'KOMUNITAS', 'Farmasi Komunitas', 'Darmo, Surabaya', 16, '2027-11-01', ['Pelayanan Resep', 'Swamedikasi', 'Pengendalian Stok'], ['s1-farmasi'], 'Pelayanan kefarmasian komunitas dan skrining resep elektronik.'],
        ];

        foreach ($data as $i => [$slug, $name, $type, $category, $city, $quota, $mou, $units, $progSlugs, $desc]) {
            $site = PracticeSite::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'type' => $type, 'category' => $category, 'city' => $city,
                'description' => $desc, 'units' => $units, 'quota' => $quota, 'status' => 'Aktif',
                'mou_until' => $mou, 'image' => null, 'sort_order' => $i, 'is_active' => true,
            ]);
            $site->studyPrograms()->sync(collect($progSlugs)->map(fn ($s) => $programs[$s]->id)->all());
        }
    }

    private function seedPages(): void
    {
        Page::updateOrCreate(['slug' => 'sambutan-ketua'], [
            'title' => 'Sambutan Ketua',
            'content' => 'Selamat datang di portal resmi STIKes Harmoni Medika. Kami berkomitmen menyelenggarakan pendidikan tinggi kesehatan yang unggul, humanis, dan terintegrasi dengan jejaring rumah sakit mitra.',
            'meta' => ['leader_name' => 'Dr. Contoh Nama, S.Kep., M.Kes.', 'leader_title' => 'Ketua STIKes Harmoni Medika'],
            'sort_order' => 0, 'is_active' => true,
        ]);

        Page::updateOrCreate(['slug' => 'visi-misi'], [
            'title' => 'Visi & Misi',
            'content' => 'Menjadi perguruan tinggi ilmu kesehatan rujukan yang menghasilkan tenaga kesehatan kompeten dan beretika.',
            'meta' => [
                'vision_title' => 'Unggul dalam Praktik Klinik',
                'vision' => 'Menjadi perguruan tinggi ilmu kesehatan rujukan nasional yang menghasilkan tenaga kesehatan kompeten, beretika, dan siap berpraktik di layanan kesehatan modern.',
                'missions' => [
                    'Menyelenggarakan pembelajaran berbasis bukti dan simulasi OSCE terstruktur.',
                    'Menguatkan kemitraan berkelanjutan dengan rumah sakit pendidikan dan puskesmas.',
                    'Mengembangkan riset terapan dan pengabdian masyarakat bidang kesehatan.',
                ],
                'values' => ['Humanis', 'Berintegritas', 'Kompeten', 'Kolaboratif', 'Berbudaya Mutu'],
            ],
            'sort_order' => 1, 'is_active' => true,
        ]);
    }

    private function seedPosts(User $author): void
    {
        $data = [
            ['penyerahan-mahasiswa-praktik-klinik-xii', 'Penyerahan 124 Mahasiswa Praktik Klinik Angkatan XII di Rumah Sakit Pendidikan Mitra', 'berita', 'Praktik Klinik', 'praktik-klinik', '2026-12-21', 'Humas Akademik', 'Sebanyak 124 mahasiswa resmi diterjunkan ke enam rumah sakit pendidikan mitra untuk rotasi semester genap 2026/2027.', 'Sebanyak 124 mahasiswa Program Studi S1 Ilmu Keperawatan dan Profesi Ners resmi diterjunkan ke enam rumah sakit pendidikan mitra. Sebelum penempatan, peserta telah menyelesaikan uji kredensial pra-klinik dan pembekalan keselamatan pasien. Selama 12 minggu, mahasiswa dibimbing preceptor klinis dengan rasio maksimal 1:6.'],
            ['jadwal-pembekalan-kredensial-genap', 'Jadwal Pembekalan & Uji Kredensial Praktik Klinik Semester Genap 2026/2027', 'pengumuman', 'Pengumuman Resmi', 'pengumuman', '2026-12-22', 'Bagian Akademik', 'Pembekalan dan uji kredensial pra-klinik wajib diikuti seluruh mahasiswa peserta rotasi semester genap.', 'Seluruh peserta rotasi wajib mengikuti pembekalan dan uji kredensial sesuai jadwal Bagian Akademik. Peserta membawa kartu mahasiswa dan sertifikat BLS yang masih berlaku. Hasil diumumkan paling lambat tiga hari kerja setelah pelaksanaan.'],
            ['hibah-penelitian-antiseptik-herbal', 'Hibah Penelitian Terapan Dosen Farmasi untuk Formulasi Antiseptik Herbal', 'berita', 'Berita Kampus', 'berita', '2026-12-17', 'Humas Akademik', 'Tim dosen S1 Farmasi memperoleh hibah penelitian terapan formulasi antiseptik herbal berbasis bahan alam lokal.', 'Tim dosen S1 Farmasi memperoleh hibah penelitian terapan antiseptik herbal. Mahasiswa terlibat dalam pengujian stabilitas dan efektivitas sediaan di laboratorium farmasi kampus.'],
            ['workshop-kurikulum-osce-kebidanan', 'Workshop Kurikulum Berbasis Outcome & Evaluasi OSCE Kebidanan 2026', 'berita', 'Berita Kampus', 'berita', '2026-12-12', 'Program Studi D3 Kebidanan', 'Dosen dan preceptor kebidanan mengevaluasi OSCE dan menyelaraskan capaian pembelajaran dengan standar profesi.', 'Program Studi D3 Kebidanan menyelenggarakan workshop kurikulum berbasis outcome dan evaluasi OSCE bersama preceptor mitra. Hasil workshop menjadi dasar revisi kurikulum semester berikutnya.'],
            ['penyerahan-beasiswa-inklusi-2026', 'Penyerahan Beasiswa Inklusi bagi Mahasiswa Berprestasi Tahun 2026', 'pengumuman', 'Pengumuman Resmi', 'pengumuman', '2026-12-08', 'Bagian Kemahasiswaan', 'Penerima beasiswa inklusi diundang menghadiri penyerahan resmi dan penandatanganan berita acara.', 'Penerima beasiswa wajib membawa kartu mahasiswa dan salinan buku tabungan aktif pada agenda penyerahan resmi di aula kampus.'],
            ['kunjungan-mitra-klinik-harapan-nusantara', 'Kunjungan Mitra Klinik RS Harapan Nusantara untuk Penguatan Rotasi Praktik', 'berita', 'Berita Kampus', 'berita', '2026-12-02', 'Humas Akademik', 'Kunjungan kerja memperkuat kerja sama lahan praktik klinik dengan RS Harapan Nusantara Surabaya.', 'Kunjungan membahas jadwal rotasi, kebutuhan pembimbing klinik, dan pemetaan unit IGD, ICU, serta bedah umum untuk mahasiswa keperawatan.'],
        ];

        foreach ($data as [$slug, $title, $type, $category, $catSlug, $date, $authorName, $excerpt, $body]) {
            Post::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'type' => $type, 'category' => $category,
                'excerpt' => $excerpt, 'content' => array_filter(array_map('trim', explode('. ', $body))),
                'author_id' => $author->id, 'status' => 'published',
                'published_at' => $date.' 08:00:00', 'image' => null,
            ]);
        }
    }

    private function seedSlides(): void
    {
        $data = [
            ['Pendidikan Tinggi Kesehatan Berbasis Praktik Klinik Terpadu', 'Pusat informasi resmi akademik, berita kampus, dan sebaran lahan praktik klinik mitra.', 'Jelajahi Lahan Praktik', '/lahan-praktik', 'Lihat Program Studi', '/program-studi'],
            ['Kemitraan Klinik dengan Rumah Sakit Pendidikan', '24 lahan praktik mitra dengan pembimbing klinik tersertifikasi untuk setiap program studi.', 'Berita & Pengumuman', '/berita', 'Visi, Misi & Sambutan', '/profil'],
            ['Calon Mahasiswa, Mulai Perjalanan Akademikmu', 'Kenali empat program studi dan fasilitas pembelajaran pendukung pengalaman belajar klinik.', 'Lihat Program Studi', '/program-studi', 'Lihat Fasilitas', '/fasilitas'],
        ];
        foreach ($data as $i => [$title, $desc, $pt, $pu, $st, $su]) {
            HeroSlide::updateOrCreate(['title' => $title], [
                'description' => $desc, 'image' => null, 'primary_text' => $pt, 'primary_url' => $pu,
                'secondary_text' => $st, 'secondary_url' => $su, 'sort_order' => $i, 'is_active' => true,
            ]);
        }
    }

    private function seedFacilities(): void
    {
        $data = [
            ['fact_check', 'Laboratorium OSCE', '14 Bilik', 'Simulasi ujian kompetensi terstandar dengan kamera observasi dan manekin interaktif.'],
            ['local_hospital', 'Mini Hospital & Ruang Nifas', 'Bangsal Simulasi', 'Bangsal simulasi keperawatan dan ruang bersalin menyerupai rumah sakit pendidikan.'],
            ['menu_book', 'Perpustakaan', 'Akses Jurnal', 'Akses jurnal kesehatan internasional dan layanan referensi sivitas akademika.'],
            ['science', 'Lab Farmasi', 'Farmakologi', 'Laboratorium farmakologi, formulasi sediaan, dan ruang diskusi klinis.'],
            ['monitor_heart', 'Lab Keperawatan', 'Keterampilan Klinik', 'Sarana latihan keterampilan klinik dengan peralatan standar rumah sakit.'],
            ['groups', 'Aula & Ruang Diskusi', 'Kegiatan Akademik', 'Ruang seminar dan pembekalan pra-klinik untuk kegiatan akademik kampus.'],
        ];
        foreach ($data as $i => [$icon, $name, $meta, $desc]) {
            Facility::updateOrCreate(['name' => $name], ['icon' => $icon, 'meta' => $meta, 'description' => $desc, 'sort_order' => $i, 'is_active' => true]);
        }
    }

    private function seedTestimonials(): void
    {
        $data = [
            ['Aisyah Rahmadani', 'Mahasiswa Profesi Ners', 'Rotasi klinik dengan pembimbing bersertifikat membuat saya percaya diri menghadapi dunia kerja.'],
            ['Bimo Prasetyo', 'Alumni S1 Farmasi', 'Praktik di instalasi farmasi rumah sakit memberi pengalaman nyata di luar teori.'],
            ['Sinta Dewi', 'Mahasiswa D3 Kebidanan', 'Fasilitas OSCE dan mini hospital membantu berlatih sebelum ke lahan praktik.'],
        ];
        foreach ($data as $i => [$name, $role, $quote]) {
            Testimonial::updateOrCreate(['name' => $name], ['role' => $role, 'quote' => $quote, 'sort_order' => $i, 'is_active' => true]);
        }
    }

    private function seedLinks(): void
    {
        foreach (['SIAKAD Kampus', 'PMB Online', 'E-Learning LMS', 'Perpustakaan Digital', 'Repository Ilmiah'] as $i => $label) {
            SiteLink::updateOrCreate(['label' => $label], ['url' => '#', 'sort_order' => $i, 'is_active' => true]);
        }
    }
}
