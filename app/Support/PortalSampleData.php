<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Temporary in-memory sample data for the public portal prototype.
 *
 * All institutional details (leader name, address, contacts, study programs,
 * facilities, vision/mission) are simulated placeholders and must be replaced
 * with verified content / database records in a later stage.
 */
class PortalSampleData
{
    public static function siteInfo(): array
    {
        return [
            'name' => 'Universitas Islam Banjarmasin',
            'header_tagline' => 'Simulasi Portal Akademik & Kegiatan Keagamaan',
            'simulation_label' => 'Data Contoh Simulasi',
            'description' => 'Proyek simulasi portal institusi perguruan tinggi berbasis keagamaan. Seluruh nama pimpinan, kontak, program studi, dan fasilitas merupakan data contoh placeholder.',
            'address' => 'Jl. [Alamat Kampus Placeholder], Banjarmasin, Kalimantan Selatan',
            'email' => 'info@uib-simulasi.ac.id',
            'phone' => '(0511) 000-0000',
            'hero_title' => 'Membangun Keilmuan, Akhlak, dan Pengabdian',
            'hero_description' => 'Temukan profil institusi, program studi, berita kampus, pengumuman akademik, serta jadwal kajian dan kegiatan keagamaan bagi mahasiswa, dosen, dan masyarakat umum.',
        ];
    }

    public static function navigation(): array
    {
        return [
            ['key' => 'home', 'label' => 'Beranda', 'route' => 'portal.home'],
            ['key' => 'agenda', 'label' => 'Agenda Keagamaan', 'route' => 'portal.agenda.index', 'icon' => 'event'],
            ['key' => 'profile', 'label' => 'Profil', 'route' => 'portal.profile'],
            ['key' => 'news', 'label' => 'Berita', 'route' => 'portal.news.index'],
            ['key' => 'announcements', 'label' => 'Pengumuman', 'route' => 'portal.announcements.index'],
            ['key' => 'programs', 'label' => 'Program Studi', 'route' => 'portal.programs.index'],
        ];
    }

    public static function religiousEvents(): array
    {
        return [
            [
                'slug' => 'kajian-tafsir-tematik-etika-keilmuan',
                'title' => 'Kajian Tafsir Tematik: Etika Keilmuan dalam Islam',
                'category' => 'Kajian Rutin',
                'description' => 'Kajian tafsir tematik yang membahas adab dalam menuntut ilmu, tanggung jawab akademik, dan integritas keilmuan dalam kehidupan kampus. Terbuka bagi mahasiswa, dosen, dan masyarakat umum.',
                'speaker' => 'Ust. [Nama Narasumber Placeholder]',
                'event_date' => '2027-01-15',
                'start_time' => '08:30',
                'end_time' => '10:00',
                'location' => 'Masjid Kampus Al-Hikmah',
                'status' => 'published',
            ],
            [
                'slug' => 'halaqah-tahsin-tilawah-alquran',
                'title' => "Halaqah Tahsin & Tilawah Al-Qur'an Terpadu",
                'category' => 'Bina Mahasiswa',
                'description' => 'Pembinaan bacaan Al-Qur’an dan penguatan tajwid secara bertahap dalam kelompok kecil, dipandu oleh tim pembina keagamaan kampus.',
                'speaker' => 'Tim Pembina Keagamaan Kampus (Placeholder)',
                'event_date' => '2027-01-20',
                'start_time' => '16:00',
                'end_time' => '17:30',
                'location' => 'Aula Pusat Studi Islam',
                'status' => 'published',
            ],
            [
                'slug' => 'dialog-fiqih-muamalah-kontemporer',
                'title' => 'Dialog Fiqih Muamalah Kontemporer bagi Mahasiswa',
                'category' => 'Kajian Rutin',
                'description' => 'Forum dialog tentang penerapan prinsip muamalah Islam dalam transaksi dan aktivitas ekonomi sehari-hari di lingkungan kampus.',
                'speaker' => null,
                'event_date' => '2027-01-25',
                'start_time' => '13:30',
                'end_time' => null,
                'location' => 'Ruang Seminar Fakultas',
                'status' => 'published',
            ],
            [
                'slug' => 'doa-bersama-refleksi-akhir-tahun-akademik',
                'title' => 'Doa Bersama & Refleksi Akhir Tahun Akademik',
                'category' => 'Peringatan Hari Besar',
                'description' => 'Refleksi bersama atas perjalanan tahun akademik serta doa penutup yang diikuti sivitas akademika dan undangan masyarakat.',
                'speaker' => 'Dr. [Nama Penceramah Placeholder]',
                'event_date' => '2025-12-22',
                'start_time' => '09:00',
                'end_time' => '11:30',
                'location' => 'Auditorium Utama Kampus',
                'status' => 'published',
            ],
            [
                'slug' => 'rapat-persiapan-kajian-ramadan-draft',
                'title' => 'Rapat Persiapan Kajian Ramadan (Draft)',
                'category' => 'Kajian Rutin',
                'description' => 'Data draft untuk pengujian hak akses: tidak boleh ditampilkan pada halaman publik maupun detail agenda publik.',
                'speaker' => 'Panitia Kajian (Placeholder)',
                'event_date' => '2027-02-10',
                'start_time' => '10:00',
                'end_time' => '11:00',
                'location' => 'Ruang Rapat Pimpinan',
                'status' => 'draft',
            ],
        ];
    }

    public static function publishedReligiousEvents(): array
    {
        $published = array_values(array_filter(
            self::religiousEvents(),
            fn (array $event): bool => $event['status'] === 'published'
        ));

        $upcoming = [];
        $past = [];
        $today = Carbon::today();

        foreach ($published as $event) {
            if (Carbon::parse($event['event_date'])->lessThan($today)) {
                $past[] = $event;
            } else {
                $upcoming[] = $event;
            }
        }

        usort($upcoming, fn (array $a, array $b): int => strcmp($a['event_date'], $b['event_date']));
        usort($past, fn (array $a, array $b): int => strcmp($b['event_date'], $a['event_date']));

        return array_merge($upcoming, $past);
    }

    public static function findPublishedEvent(string $slug): ?array
    {
        foreach (self::publishedReligiousEvents() as $event) {
            if ($event['slug'] === $slug) {
                return $event;
            }
        }

        return null;
    }

    public static function eventStatus(array $event): string
    {
        return Carbon::parse($event['event_date'])->lessThan(Carbon::today()) ? 'done' : 'upcoming';
    }

    public static function formatDate(string $date): string
    {
        return Carbon::parse($date)->locale('id')->translatedFormat('l, j F Y');
    }

    public static function formatShortDate(string $date): string
    {
        return Carbon::parse($date)->locale('id')->translatedFormat('j M Y');
    }

    public static function formatTimeRange(array $event): string
    {
        $start = str_replace(':', '.', $event['start_time']);

        if (! empty($event['end_time'])) {
            return $start.' – '.str_replace(':', '.', $event['end_time']).' WITA';
        }

        return $start.' WITA';
    }

    public static function eventCategories(): array
    {
        $categories = [];

        foreach (self::publishedReligiousEvents() as $event) {
            if (! in_array($event['category'], $categories, true)) {
                $categories[] = $event['category'];
            }
        }

        return $categories;
    }

    public static function news(): array
    {
        return [
            [
                'slug' => 'simposium-nasional-pendidikan-islam-berkelanjutan',
                'title' => 'Simposium Nasional Pendidikan Islam Berkelanjutan',
                'category' => 'Akademik',
                'date' => '2026-12-19',
                'image' => '/images/news-seminar.jpg',
                'image_alt' => 'Suasana seminar akademik di aula kampus (gambar ilustrasi simulasi)',
                'excerpt' => 'Forum diskusi dosen dan peneliti membahas penguatan kurikulum berbasis karakter.',
                'body' => [
                    'Simposium Nasional Pendidikan Islam Berkelanjutan menjadi ruang pertukaran gagasan bagi dosen, peneliti, dan praktisi pendidikan. Kegiatan ini membahas penguatan kurikulum yang memadukan keilmuan, karakter, dan pengabdian masyarakat.',
                    'Para peserta menyepakati perlunya kolaborasi riset terapan yang menjawab tantangan pendidikan di tingkat lokal maupun nasional. Seluruh informasi dalam artikel ini merupakan data contoh simulasi.',
                ],
            ],
            [
                'slug' => 'pembaruan-koleksi-literatur-perpustakaan-pusat',
                'title' => 'Pembaruan Koleksi Literatur di Perpustakaan Pusat',
                'category' => 'Fasilitas',
                'date' => '2026-12-14',
                'image' => '/images/news-library.jpg',
                'image_alt' => 'Ruang baca perpustakaan pusat kampus (gambar ilustrasi simulasi)',
                'excerpt' => 'Penambahan koleksi referensi keislaman dan ruang baca tenang untuk mahasiswa.',
                'body' => [
                    'Perpustakaan Pusat menambah koleksi referensi keislaman, kitab klasik, serta jurnal ilmiah untuk mendukung kegiatan belajar dan riset mahasiswa.',
                    'Penataan ruang baca juga disesuaikan agar tercipta suasana belajar yang tenang dan nyaman. Seluruh informasi dalam artikel ini merupakan data contoh simulasi.',
                ],
            ],
            [
                'slug' => 'penguatan-kegiatan-kajian-rutin-kampus',
                'title' => 'Penguatan Kegiatan Kajian Rutin di Lingkungan Kampus',
                'category' => 'Keagamaan',
                'date' => '2026-12-08',
                'image' => '/images/campus-hero.jpg',
                'image_alt' => 'Lingkungan halaman utama kampus (gambar ilustrasi simulasi)',
                'excerpt' => 'Jadwal kajian tematik disusun ulang agar mudah diakses mahasiswa dan masyarakat sekitar.',
                'body' => [
                    'Pengelolaan jadwal kajian dan kegiatan keagamaan kampus disusun secara lebih tertib melalui pembaruan agenda publik yang dapat diakses tanpa login.',
                    'Kegiatan ini menjadi bagian dari upaya menghadirkan informasi keagamaan yang jelas bagi sivitas akademika dan masyarakat. Seluruh informasi dalam artikel ini merupakan data contoh simulasi.',
                ],
            ],
        ];
    }

    public static function findNews(string $slug): ?array
    {
        foreach (self::news() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function announcements(): array
    {
        return [
            [
                'title' => 'Penyesuaian Jam Layanan Administrasi Libur Akhir Tahun',
                'category' => 'Akademik',
                'date' => '2026-12-22',
                'summary' => 'Informasi jadwal operasional layanan umum selama masa pergantian semester.',
                'important' => true,
            ],
            [
                'title' => 'Jadwal Orientasi Kegiatan Keagamaan Mahasiswa Baru',
                'category' => 'Kemahasiswaan',
                'date' => '2026-12-18',
                'summary' => "Pembagian kelompok halaqah dan pendampingan baca tulis Al-Qur'an.",
                'important' => false,
            ],
            [
                'title' => 'Undangan Kajian Terbuka untuk Masyarakat Sekitar Kampus',
                'category' => 'Umum',
                'date' => '2026-12-10',
                'summary' => 'Kajian tematik bulanan terbuka tanpa pendaftaran awal di Masjid Kampus.',
                'important' => false,
            ],
        ];
    }

    public static function leaderWelcome(): array
    {
        return [
            'name' => 'Prof. Dr. [Nama Pimpinan Placeholder]',
            'role' => 'Rektor Universitas Islam Banjarmasin (Data Placeholder)',
            'quote' => 'Universitas Islam Banjarmasin hadir sebagai ruang tumbuhnya tradisi intelektual yang kokoh sekaligus pembinaan akhlak mulia bagi generasi penerus bangsa.',
        ];
    }

    public static function visionMission(): array
    {
        return [
            'vision' => 'Menjadi perguruan tinggi Islam yang unggul dalam pengembangan ilmu pengetahuan, integritas moral, dan pengabdian masyarakat.',
            'missions' => [
                'Menyelenggarakan pendidikan tinggi yang terintegrasi dengan nilai keislaman.',
                'Mengembangkan riset terapan yang bermanfaat bagi masyarakat Banua dan nasional.',
                'Membina kehidupan kampus yang religius, inklusif, dan berdaya saing.',
            ],
        ];
    }

    public static function programs(): array
    {
        return [
            [
                'level' => 'Contoh Program Studi • S1',
                'name' => 'Pendidikan Agama Islam',
                'summary' => 'Menyiapkan tenaga pendidik yang menguasai pedagogi modern dan nilai-nilai keislaman.',
            ],
            [
                'level' => 'Contoh Program Studi • S1',
                'name' => 'Ekonomi Syariah',
                'summary' => 'Mempelajari tata kelola ekonomi dan keuangan syariah yang etis dan adaptif.',
            ],
            [
                'level' => 'Contoh Program Studi • S1',
                'name' => 'Komunikasi & Penyiaran Islam',
                'summary' => 'Mengembangkan keterampilan komunikasi publik dan dakwah di era media digital.',
            ],
        ];
    }

    public static function facilities(): array
    {
        return [
            [
                'icon' => 'mosque',
                'name' => 'Masjid Kampus',
                'summary' => 'Pusat ibadah dan kajian keagamaan rutin sivitas.',
            ],
            [
                'icon' => 'local_library',
                'name' => 'Perpustakaan Terpadu',
                'summary' => 'Ruang baca tenang dengan koleksi literatur ilmiah.',
            ],
            [
                'icon' => 'computer',
                'name' => 'Laboratorium Bahasa',
                'summary' => 'Sarana pembinaan bahasa Arab, Inggris, dan riset.',
            ],
            [
                'icon' => 'groups',
                'name' => 'Aula Serbaguna',
                'summary' => 'Ruang seminar, kuliah umum, dan kegiatan mahasiswa.',
            ],
        ];
    }
}
