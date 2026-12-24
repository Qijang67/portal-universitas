<?php

namespace Database\Seeders;

use App\Models\ReligiousEvent;
use Illuminate\Database\Seeder;

/**
 * Data contoh simulasi agenda keagamaan.
 * Sumber: app/Support/PortalSampleData.php::religiousEvents()
 * Komposisi: 4 agenda `published` + 1 agenda `draft` untuk uji hak akses publik.
 */
class ReligiousEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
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
                'status' => ReligiousEvent::STATUS_PUBLISHED,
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
                'status' => ReligiousEvent::STATUS_PUBLISHED,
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
                'status' => ReligiousEvent::STATUS_PUBLISHED,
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
                'status' => ReligiousEvent::STATUS_PUBLISHED,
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
                'status' => ReligiousEvent::STATUS_DRAFT,
            ],
        ];

        foreach ($events as $event) {
            ReligiousEvent::updateOrCreate(['slug' => $event['slug']], $event);
        }
    }
}
