<?php

namespace App\Http\Controllers\Concerns;

use Carbon\Carbon;

/**
 * Data contoh tahap frontend.
 *
 * Nanti diganti query Eloquent (Post, StudyProgram, PracticeSite, dst.)
 * tanpa mengubah struktur array yang dikirim ke view.
 */
trait ProvidesPublicData
{
    /** @return array<int, array<string, mixed>> */
    protected function studyPrograms(): array
    {
        return [
            [
                'slug' => 's1-keperawatan',
                'name' => 'S1 Ilmu Keperawatan',
                'short_name' => 'S1 Keperawatan',
                'code' => 'S1-KEP',
                'icon' => 'medical_services',
                'description' => 'Pendidikan keperawatan berbasis bukti dengan rotasi klinik intensif di rumah sakit pendidikan mitra, berfokus pada asuhan medikal bedah, kegawatdaruratan, dan perawatan intensif.',
                'competencies' => ['Keperawatan Medikal Bedah', 'Keperawatan Gawat Darurat', 'Keperawatan Intensif', 'Etika & Keselamatan Pasien'],
                'careers' => ['Perawat Rumah Sakit', 'Perawat IGD & ICU', 'Peneliti Kesehatan'],
            ],
            [
                'slug' => 'profesi-ners',
                'name' => 'Pendidikan Profesi Ners',
                'short_name' => 'Profesi Ners',
                'code' => 'PROF-NERS',
                'icon' => 'stethoscope',
                'description' => 'Program profesi satu tahun untuk mengintegrasikan kompetensi akademik dan klinik melalui praktik keperawatan profesional di bangsal, geriatri, dan manajemen keperawatan.',
                'competencies' => ['Manajemen Keperawatan', 'Keperawatan Gerontik', 'Rehabilitasi Medik', 'Kepemimpinan Klinik'],
                'careers' => ['Ners Profesional', 'Kepala Ruangan', 'Manajer Keperawatan'],
            ],
            [
                'slug' => 'd3-kebidanan',
                'name' => 'D3 Kebidanan',
                'short_name' => 'D3 Kebidanan',
                'code' => 'D3-KEB',
                'icon' => 'pregnant_woman',
                'description' => 'Pendidikan kebidanan vokasional dengan praktik asuhan persalinan, nifas, dan neonatologi di RSIA dan puskesmas mitra, didukung simulasi OSCE terstruktur.',
                'competencies' => ['Asuhan Persalinan', 'Asuhan Nifas & Neonatus', 'Pelayanan KIA/KB', 'Kegawatdaruratan Obstetri'],
                'careers' => ['Bidan Rumah Sakit', 'Bidan Puskesmas', 'Bidan Praktik Mandiri'],
            ],
            [
                'slug' => 's1-farmasi',
                'name' => 'S1 Farmasi',
                'short_name' => 'S1 Farmasi',
                'code' => 'S1-FAR',
                'icon' => 'science',
                'description' => 'Pendidikan kefarmasian klinis dan komunitas melalui praktik di instalasi farmasi rumah sakit dan apotek pendidikan mitra, termasuk konseling terapi obat.',
                'competencies' => ['Farmasi Klinis', 'Manajemen Instalasi Farmasi', 'Pelayanan Informasi Obat', 'Swamedikasi'],
                'careers' => ['Apoteker Rumah Sakit', 'Apoteker Komunitas', 'Industri Farmasi'],
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    protected function practiceSites(): array
    {
        return [
            [
                'slug' => 'rs-harapan-nusantara-surabaya',
                'name' => 'RS Harapan Nusantara Surabaya',
                'type' => 'TIPE A',
                'category' => 'RS Pendidikan',
                'city' => 'Surabaya, Jawa Timur',
                'description' => 'Pusat rotasi keperawatan medikal bedah, gawat darurat (IGD), dan perawatan intensif dengan 8 pembimbing klinik tersertifikasi.',
                'quota' => 36,
                'status' => 'Aktif',
                'mou_label' => 'Desember 2028',
                'programs' => ['s1-keperawatan', 'profesi-ners'],
                'units' => ['IGD', 'ICU', 'Bedah Umum', 'Anak'],
                'image' => null,
            ],
            [
                'slug' => 'rsia-bunda-kasih-surabaya',
                'name' => 'RSIA Bunda Kasih Surabaya',
                'type' => 'RSIA',
                'category' => 'RS Ibu & Anak',
                'city' => 'Surabaya Timur',
                'description' => 'Lahan praktik unggulan asuhan kebidanan komprehensif, persalinan normal, perawatan nifas, serta neonatologi (NICU).',
                'quota' => 24,
                'status' => 'Aktif',
                'mou_label' => 'Agustus 2029',
                'programs' => ['d3-kebidanan', 's1-keperawatan'],
                'units' => ['Kamar Bersalin', 'Poli KIA', 'NICU'],
                'image' => null,
            ],
            [
                'slug' => 'rs-umum-cakra-husada',
                'name' => 'RS Umum Cakra Husada',
                'type' => 'TIPE B',
                'category' => 'RS Umum',
                'city' => 'Sukolilo, Surabaya',
                'description' => 'Praktik kerja lapangan farmasi klinis, manajemen instalasi farmasi rumah sakit, dan konseling terapi obat pasien rawat inap.',
                'quota' => 18,
                'status' => 'Aktif',
                'mou_label' => 'Oktober 2027',
                'programs' => ['s1-farmasi'],
                'units' => ['Depo Rawat Jalan', 'Gudang Farmasi', 'PIO'],
                'image' => null,
            ],
            [
                'slug' => 'puskesmas-sukamaju-surabaya',
                'name' => 'Puskesmas Sukamaju Surabaya',
                'type' => 'PUSKESMAS',
                'category' => 'Layanan Primer',
                'city' => 'Wonokromo, Surabaya',
                'description' => 'Lahan praktik pelayanan kesehatan primer, keperawatan komunitas keluarga, imunisasi, dan klinik KIA terpadu.',
                'quota' => 28,
                'status' => 'Aktif',
                'mou_label' => 'Mei 2028',
                'programs' => ['d3-kebidanan', 'profesi-ners'],
                'units' => ['Poli Umum', 'KIA/KB', 'Posyandu Binaan'],
                'image' => null,
            ],
            [
                'slug' => 'rs-bhakti-karya-sidoarjo',
                'name' => 'RS Bhakti Karya Sidoarjo',
                'type' => 'TIPE B',
                'category' => 'RS Umum',
                'city' => 'Kabupaten Sidoarjo',
                'description' => 'Stase manajemen keperawatan bangsal, keperawatan gerontik, serta rehabilitasi medik dengan rasio bimbingan 1:6.',
                'quota' => 30,
                'status' => 'Aktif',
                'mou_label' => 'Januari 2029',
                'programs' => ['profesi-ners', 's1-keperawatan'],
                'units' => ['Ruang Penyakit Dalam', 'Geriatri', 'Manajemen Bangsal'],
                'image' => null,
            ],
            [
                'slug' => 'apotek-pendidikan-sehat-farma',
                'name' => 'Apotek Pendidikan Sehat Farma',
                'type' => 'KOMUNITAS',
                'category' => 'Farmasi Komunitas',
                'city' => 'Darmo, Surabaya',
                'description' => 'Praktik pelayanan kefarmasian komunitas, skrining resep elektronik, swamedikasi, dan manajemen rantai pasok obat.',
                'quota' => 16,
                'status' => 'Aktif',
                'mou_label' => 'November 2027',
                'programs' => ['s1-farmasi'],
                'units' => ['Pelayanan Resep', 'Swamedikasi', 'Pengendalian Stok'],
                'image' => null,
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    protected function posts(): array
    {
        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $format = function (array $post) use ($months): array {
            $date = Carbon::parse($post['date']);
            $post['date_label'] = $date->day.' '.$months[(int) $date->month].' '.$date->year;

            return $post;
        };

        return array_map($format, [
            [
                'slug' => 'penyerahan-mahasiswa-praktik-klinik-xii',
                'title' => 'Penyerahan 124 Mahasiswa Praktik Klinik Angkatan XII di Rumah Sakit Pendidikan Mitra',
                'type' => 'berita',
                'category' => 'Praktik Klinik',
                'category_slug' => 'praktik-klinik',
                'date' => '2026-12-21',
                'author' => 'Humas Akademik',
                'excerpt' => 'Sebanyak 124 mahasiswa S1 Keperawatan dan Profesi Ners resmi diterjunkan ke enam rumah sakit pendidikan mitra untuk rotasi semester genap 2026/2027.',
                'content' => [
                    'Sebanyak 124 mahasiswa Program Studi S1 Ilmu Keperawatan dan Pendidikan Profesi Ners STIKes Harmoni Medika resmi diterjunkan ke enam rumah sakit pendidikan mitra untuk menjalani rotasi praktik klinik semester genap tahun akademik 2026/2027.',
                    'Sebelum penempatan, seluruh peserta telah menyelesaikan ujian kredensial pra-klinik di Laboratorium OSCE kampus serta memperoleh pembekalan keselamatan pasien (patient safety), pencegahan pengendalian infeksi (PPI), dan etika komunikasi terapeutik.',
                    'Koordinator Lahan Praktik Klinik menyampaikan bahwa selama 12 minggu ke depan, mahasiswa akan dibimbing langsung oleh preceptor klinis rumah sakit dengan rasio pendampingan maksimal 1:6 guna memastikan pencapaian target kompetensi di unit IGD, ICU, dan rawat inap medikal bedah.',
                ],
                'image' => null,
            ],
            [
                'slug' => 'jadwal-pembekalan-kredensial-genap',
                'title' => 'Jadwal Pembekalan & Uji Kredensial Praktik Klinik Semester Genap 2026/2027',
                'type' => 'pengumuman',
                'category' => 'Pengumuman Resmi',
                'category_slug' => 'pengumuman',
                'date' => '2026-12-22',
                'author' => 'Bagian Akademik',
                'excerpt' => 'Pembekalan dan uji kredensial pra-klinik wajib diikuti seluruh mahasiswa peserta rotasi semester genap, termasuk ujian OSCE dan verifikasi berkas.',
                'content' => [
                    'Seluruh mahasiswa peserta rotasi praktik klinik semester genap 2026/2027 wajib mengikuti pembekalan dan uji kredensial pra-klinik sesuai jadwal yang diterbitkan Bagian Akademik.',
                    'Peserta diminta membawa kartu mahasiswa, bukti pembayaran, dan sertifikat BLS yang masih berlaku. Mahasiswa yang belum menyelesaikan verifikasi berkas tidak dapat mengikuti ujian OSCE.',
                    'Hasil uji kredensial akan diumumkan melalui portal dan papan pengumuman program studi paling lambat tiga hari kerja setelah pelaksanaan.',
                ],
                'image' => null,
            ],
            [
                'slug' => 'hibah-penelitian-antiseptik-herbal',
                'title' => 'Hibah Penelitian Terapan Dosen Farmasi untuk Formulasi Antiseptik Herbal',
                'type' => 'berita',
                'category' => 'Berita Kampus',
                'category_slug' => 'berita',
                'date' => '2026-12-17',
                'author' => 'Humas Akademik',
                'excerpt' => 'Tim dosen S1 Farmasi memperoleh hibah penelitian terapan untuk formulasi antiseptik herbal berbasis bahan alam lokal.',
                'content' => [
                    'Tim dosen Program Studi S1 Farmasi STIKes Harmoni Medika memperoleh hibah penelitian terapan untuk pengembangan formulasi antiseptik herbal berbasis bahan alam lokal.',
                    'Penelitian ini melibatkan mahasiswa dalam pengujian stabilitas dan efektivitas sediaan, sekaligus memperkuat pembelajaran berbasis riset di Laboratorium Farmasi kampus.',
                    'Luaran penelitian ditargetkan berupa publikasi ilmiah dan prototipe sediaan yang dapat dikembangkan bersama mitra industri farmasi.',
                ],
                'image' => null,
            ],
            [
                'slug' => 'workshop-kurikulum-osce-kebidanan',
                'title' => 'Workshop Kurikulum Berbasis Outcome & Evaluasi OSCE Kebidanan 2026',
                'type' => 'berita',
                'category' => 'Berita Kampus',
                'category_slug' => 'berita',
                'date' => '2026-12-12',
                'author' => 'Program Studi D3 Kebidanan',
                'excerpt' => 'Dosen dan preceptor kebidanan mengevaluasi pelaksanaan OSCE dan menyelaraskan capaian pembelajaran dengan standar profesi.',
                'content' => [
                    'Program Studi D3 Kebidanan menyelenggarakan workshop kurikulum berbasis outcome dan evaluasi OSCE bersama preceptor dari rumah sakit dan puskesmas mitra.',
                    'Workshop membahas penyelarasan capaian pembelajaran lulusan dengan standar profesi bidan, bank soal OSCE, serta pelatihan penguji eksternal.',
                    'Hasil workshop menjadi dasar revisi kurikulum dan peningkatan kualitas stasiun OSCE pada semester berikutnya.',
                ],
                'image' => null,
            ],
            [
                'slug' => 'penyerahan-beasiswa-inklusi-2026',
                'title' => 'Penyerahan Beasiswa Inklusi bagi Mahasiswa Berprestasi Tahun 2026',
                'type' => 'pengumuman',
                'category' => 'Pengumuman Resmi',
                'category_slug' => 'pengumuman',
                'date' => '2026-12-08',
                'author' => 'Bagian Kemahasiswaan',
                'excerpt' => 'Mahasiswa penerima beasiswa inklusi diundang menghadiri penyerahan resmi dan penandatanganan berita acara penerimaan.',
                'content' => [
                    'Bagian Kemahasiswaan mengundang mahasiswa penerima beasiswa inklusi tahun 2026 untuk menghadiri agenda penyerahan resmi di aula kampus.',
                    'Penerima wajib membawa kartu mahasiswa dan salinan buku tabungan aktif sesuai ketentuan yang tercantum pada surat undangan.',
                    'Informasi lebih lanjut dapat diperoleh melalui Bagian Kemahasiswaan pada hari dan jam kerja.',
                ],
                'image' => null,
            ],
            [
                'slug' => 'kunjungan-mitra-klinik-harapan-nusantara',
                'title' => 'Kunjungan Mitra Klinik RS Harapan Nusantara untuk Penguatan Rotasi Praktik',
                'type' => 'berita',
                'category' => 'Berita Kampus',
                'category_slug' => 'berita',
                'date' => '2026-12-02',
                'author' => 'Humas Akademik',
                'excerpt' => 'STIKes Harmoni Medika mengunjungi RS Harapan Nusantara Surabaya untuk memperkuat rotasi praktik klinik mahasiswa.',
                'content' => [
                    'STIKes Harmoni Medika melakukan kunjungan kerja ke RS Harapan Nusantara Surabaya untuk memperkuat kerja sama lahan praktik klinik.',
                    'Kunjungan membahas penyesuaian jadwal rotasi, kebutuhan pembimbing klinik, dan pemetaan unit IGD, ICU, serta bedah umum untuk mahasiswa keperawatan.',
                    'Kesepakatan tindak lanjut menjadi dasar pembaruan jadwal rotasi semester berikutnya.',
                ],
                'image' => null,
            ],
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    protected function heroSlides(): array
    {
        return [
            [
                'title' => 'Pendidikan Tinggi Kesehatan Berbasis Praktik Klinik Terpadu',
                'description' => 'Pusat informasi resmi akademik, berita kampus, dan sebaran lahan praktik klinik mitra bagi calon mahasiswa, mahasiswa aktif, orang tua, dan institusi kesehatan.',
                'image' => null,
                'primary_url' => '/lahan-praktik',
                'primary_text' => 'Jelajahi Lahan Praktik',
                'secondary_url' => '/program-studi',
                'secondary_text' => 'Lihat Program Studi',
            ],
            [
                'title' => 'Kemitraan Klinik dengan Rumah Sakit Pendidikan',
                'description' => '24 lahan praktik mitra dengan pembimbing klinik tersertifikasi untuk mendukung capaian kompetensi mahasiswa di setiap program studi.',
                'image' => null,
                'primary_url' => '/berita',
                'primary_text' => 'Berita & Pengumuman',
                'secondary_url' => '/profil',
                'secondary_text' => 'Visi, Misi & Sambutan',
            ],
            [
                'title' => 'Calon Mahasiswa, Mulai Perjalanan Akademikmu',
                'description' => 'Kenali empat program studi dan fasilitas pembelajaran kampus yang mendukung pengalaman belajar klinik yang nyata.',
                'image' => null,
                'primary_url' => '/program-studi',
                'primary_text' => 'Lihat Program Studi',
                'secondary_url' => '/fasilitas',
                'secondary_text' => 'Lihat Fasilitas',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    protected function facilities(): array
    {
        return [
            ['icon' => 'fact_check', 'name' => 'Laboratorium OSCE', 'meta' => '14 Bilik', 'description' => 'Simulasi ujian kompetensi nasional terstandar dengan kamera observasi dan manekin interaktif.'],
            ['icon' => 'local_hospital', 'name' => 'Mini Hospital & Ruang Nifas', 'meta' => 'Bangsal Simulasi', 'description' => 'Bangsal simulasi keperawatan dan ruang bersalin yang menyerupai kondisi rumah sakit pendidikan.'],
            ['icon' => 'menu_book', 'name' => 'Perpustakaan', 'meta' => 'Akses Jurnal', 'description' => 'Akses jurnal kesehatan internasional, ruang baca, dan layanan referensi untuk sivitas akademika.'],
            ['icon' => 'science', 'name' => 'Lab Farmasi', 'meta' => 'Farmakologi', 'description' => 'Laboratorium farmakologi dan formulasi sediaan, serta ruang diskusi klinis mahasiswa farmasi.'],
            ['icon' => 'monitor_heart', 'name' => 'Lab Keperawatan', 'meta' => 'Keterampilan Klinik', 'description' => 'Sarana latihan keterampilan klinik dengan manekin dan peralatan standar rumah sakit.'],
            ['icon' => 'groups', 'name' => 'Aula & Ruang Diskusi', 'meta' => 'Kegiatan Akademik', 'description' => 'Ruang seminar, pembekalan pra-klinik, dan diskusi kelompok untuk kegiatan akademik kampus.'],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    protected function testimonials(): array
    {
        return [
            ['name' => 'Aisyah Rahmadani', 'role' => 'Mahasiswa Profesi Ners', 'quote' => 'Rotasi klinik dengan pembimbing bersertifikat membuat saya percaya diri menghadapi dunia kerja di rumah sakit.'],
            ['name' => 'Bimo Prasetyo', 'role' => 'Alumni S1 Farmasi', 'quote' => 'Praktik di instalasi farmasi rumah sakit memberi pengalaman nyata yang tidak didapat dari teori saja.'],
            ['name' => 'Sinta Dewi', 'role' => 'Mahasiswa D3 Kebidanan', 'quote' => 'Fasilitas OSCE dan mini hospital membantu kami berlatih sebelum terjun langsung ke lahan praktik.'],
        ];
    }

    /** @return array<string, mixed> */
    protected function profile(): array
    {
        return [
            'leader_name' => 'Dr. Ratna Wulandari, S.Kep., M.Kes.',
            'leader_title' => 'Ketua STIKes Harmoni Medika',
            'welcome' => 'Selamat datang di portal resmi STIKes Harmoni Medika. Kami berkomitmen menyelenggarakan pendidikan tinggi kesehatan yang unggul, humanis, dan terintegrasi langsung dengan jejaring rumah sakit serta fasilitas layanan kesehatan primer, sehingga lulusan siap berpraktik dengan kompeten dan beretika.',
            'vision_title' => 'Unggul dalam Praktik Klinik',
            'vision' => 'Menjadi perguruan tinggi ilmu kesehatan rujukan nasional yang menghasilkan tenaga kesehatan kompeten, beretika, dan siap berpraktik di layanan kesehatan modern.',
            'missions' => [
                'Menyelenggarakan pembelajaran berbasis bukti ilmiah dan simulasi OSCE terstruktur.',
                'Menguatkan kemitraan berkelanjutan bersama rumah sakit pendidikan dan puskesmas.',
                'Mengembangkan riset terapan dan pengabdian masyarakat di bidang kesehatan.',
            ],
            'values' => ['Humanis', 'Berintegritas', 'Kompeten', 'Kolaboratif', 'Berbudaya Mutu'],
        ];
    }

    /**
     * Kelompokkan program pada setiap lahan praktik.
     *
     * @param  array<int, array<string, mixed>>  $sites
     * @param  array<int, array<string, mixed>>  $programs
     * @return array<int, array<string, mixed>>
     */
    protected function sitesWithPrograms(array $sites, array $programs): array
    {
        $bySlug = collect($programs)->keyBy('slug');

        return array_map(function (array $site) use ($bySlug): array {
            $site['program_details'] = collect($site['programs'])->map(fn ($slug) => $bySlug->get($slug))->filter()->values()->all();

            return $site;
        }, $sites);
    }
}
