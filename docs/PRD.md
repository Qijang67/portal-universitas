# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Portal Universitas Islam Banjarmasin

**Dokumen:** `docs/PRD.md`\
**Versi:** 1.0 -- Draft Praktikum 1\
**Status:** Draft untuk ditinjau\
**Jenis proyek:** Portal institusi perguruan tinggi\
**Nomor proyek:** 6\
**Modul khusus:** Agenda kajian dan jadwal kegiatan keagamaan\
**Nama tabel/data utama:** `religious_events`

------------------------------------------------------------------------

## 1. Ringkasan Proyek

Portal Universitas Islam Banjarmasin merupakan rancangan portal
informasi institusi perguruan tinggi berbasis keagamaan. Portal ini
menjadi media informasi bagi masyarakat, calon mahasiswa, mahasiswa,
dosen, dan sivitas akademika untuk mengenal universitas serta memperoleh
informasi kegiatan kampus.

Identitas visual yang digunakan dalam proyek ini adalah minimalis,
bersih, dan modern dengan warna utama hijau sage dan krem. Nama
Universitas Islam Banjarmasin digunakan sebagai identitas proyek untuk
kebutuhan UAS berbasis project ini.

Sesuai Project 6 pada soal UAS, fitur pembeda portal adalah **agenda
kajian dan jadwal kegiatan keagamaan**. Modul tersebut harus tersedia
pada halaman publik dan dapat dikelola melalui fitur CRUD pada halaman
admin. Data utama yang ditetapkan dalam soal adalah `religious_events`.

## 2. Latar Belakang

Perguruan tinggi membutuhkan media informasi yang dapat menyampaikan
profil institusi, informasi akademik, berita, pengumuman, serta kegiatan
kampus secara terstruktur. Informasi yang tersebar di berbagai media
dapat menyulitkan pengunjung menemukan informasi yang dibutuhkan.

Portal ini dirancang untuk mengumpulkan informasi institusi dalam satu
website. Selain fitur dasar portal perguruan tinggi, portal menyediakan
informasi agenda kajian dan kegiatan keagamaan agar pengunjung dapat
melihat jadwal kegiatan yang diselenggarakan universitas.

## 3. Tujuan Produk

1.  Menyediakan portal informasi resmi berbasis web untuk identitas
    proyek Universitas Islam Banjarmasin.
2.  Menampilkan profil universitas, sambutan pimpinan, berita,
    pengumuman, visi dan misi, program studi, serta fasilitas.
3.  Menyediakan halaman publik untuk melihat agenda kajian dan jadwal
    kegiatan keagamaan.
4.  Menyediakan halaman admin untuk mengelola konten portal dan data
    agenda kegiatan.
5.  Menghasilkan website yang responsif dan dapat diakses publik tanpa
    harus login.

## 4. Pengguna dan Hak Akses

  -----------------------------------------------------------------------
  Jenis pengguna                      Hak akses
  ----------------------------------- -----------------------------------
  Pengunjung publik                   Melihat beranda, profil, berita,
                                      pengumuman, visi-misi, program
                                      studi, fasilitas, dan agenda
                                      kegiatan yang berstatus terbit.
                                      Tidak dapat mengubah data.

  Admin                               Login ke halaman admin; melihat,
                                      menambah, mengubah, menerbitkan,
                                      membatalkan/menyembunyikan, dan
                                      menghapus data konten sesuai
                                      kebutuhan pengelolaan portal.
  -----------------------------------------------------------------------

**Ketentuan akses:** - Halaman publik dapat dibuka tanpa login. -
Halaman admin hanya dapat diakses oleh pengguna yang telah berhasil
login. - Pengunjung publik tidak memiliki akses ke halaman pengelolaan
maupun tindakan perubahan data. - Kata sandi admin tidak boleh disimpan
dalam bentuk teks biasa. - Kredensial, file `.env`, API key, dan
password tidak boleh dimasukkan ke repositori publik.

## 5. Ruang Lingkup Produk

### 5.1 Fitur publik

  -----------------------------------------------------------------------
  ID                      Fitur                   Deskripsi
  ----------------------- ----------------------- -----------------------
  PUB-01                  Beranda/Hero            Menampilkan identitas
                                                  universitas, pesan
                                                  utama, dan tautan
                                                  menuju informasi
                                                  penting.

  PUB-02                  Sambutan pimpinan       Menampilkan foto,
                                                  nama/jabatan, dan teks
                                                  sambutan pimpinan.
                                                  Konten final menunggu
                                                  data resmi atau data
                                                  simulasi yang
                                                  disepakati.

  PUB-03                  Berita kampus           Menampilkan daftar
                                                  berita dan halaman
                                                  detail berita.

  PUB-04                  Pengumuman              Menampilkan informasi
                                                  pengumuman kampus.

  PUB-05                  Visi dan misi           Menampilkan visi dan
                                                  misi universitas.

  PUB-06                  Program studi           Menampilkan daftar
                                                  program studi beserta
                                                  ringkasan informasinya.

  PUB-07                  Fasilitas               Menampilkan informasi
                                                  fasilitas kampus.

  PUB-08                  Agenda kegiatan         Menampilkan agenda
                          keagamaan               kajian dan jadwal
                                                  kegiatan keagamaan dari
                                                  data
                                                  `religious_events`.

  PUB-09                  Detail agenda           Menampilkan informasi
                                                  lengkap satu kegiatan,
                                                  termasuk waktu, tempat,
                                                  deskripsi, dan status
                                                  publikasinya.

  PUB-10                  Footer                  Menampilkan identitas,
                                                  alamat/kontak yang
                                                  telah diverifikasi, dan
                                                  tautan navigasi.
  -----------------------------------------------------------------------

### 5.2 Fitur admin

  -----------------------------------------------------------------------
  ID                      Fitur                   Deskripsi
  ----------------------- ----------------------- -----------------------
  ADM-01                  Login admin             Memungkinkan admin
                                                  masuk ke dashboard
                                                  menggunakan akun yang
                                                  sah.

  ADM-02                  Dashboard               Menampilkan ringkasan
                                                  pengelolaan konten dan
                                                  agenda.

  ADM-03                  Kelola berita           CRUD berita kampus.

  ADM-04                  Kelola pengumuman       CRUD pengumuman.

  ADM-05                  Kelola profil portal    Mengelola konten
                                                  sambutan, visi-misi,
                                                  program studi, dan
                                                  fasilitas sesuai
                                                  implementasi.

  ADM-06                  Kelola agenda kegiatan  CRUD data
                                                  `religious_events`.

  ADM-07                  Status publikasi agenda Mengatur agenda agar
                                                  dapat ditampilkan atau
                                                  disembunyikan dari
                                                  halaman publik.

  ADM-08                  Logout                  Mengakhiri sesi admin
                                                  dengan aman.
  -----------------------------------------------------------------------

**Catatan ruang lingkup:** soal UAS secara eksplisit mewajibkan fitur
dasar portal serta modul khusus pada halaman publik dan CRUD admin.
Rincian pengelolaan konten di atas merupakan rancangan kebutuhan untuk
memenuhi tujuan tersebut; bentuk akhir antarmuka dan struktur teknis
dapat disesuaikan saat tahap desain dan pengembangan.

## 6. Kebutuhan Fungsional Modul Khusus `religious_events`

Modul khusus Project 6 adalah agenda kajian dan jadwal kegiatan
keagamaan.

### 6.1 Informasi yang ditampilkan pada halaman publik

Setiap agenda yang ditampilkan sekurang-kurangnya memuat: - Nama atau
judul kegiatan. - Kategori kegiatan. - Tanggal kegiatan. - Waktu mulai
dan selesai. - Lokasi kegiatan. - Deskripsi singkat. -
Narasumber/pemateri, jika tersedia. - Informasi status kegiatan,
misalnya akan datang atau telah selesai.

### 6.2 Data yang direncanakan

  -----------------------------------------------------------------------
  Nama field usulan       Tipe data usulan        Keterangan
  ----------------------- ----------------------- -----------------------
  `id`                    BIGINT, primary key     Identitas unik agenda.

  `title`                 VARCHAR(200)            Judul kegiatan.

  `category`              VARCHAR(100)            Kategori kajian atau
                                                  kegiatan.

  `description`           TEXT                    Penjelasan kegiatan.

  `speaker`               VARCHAR(150), nullable  Nama
                                                  pemateri/narasumber
                                                  jika ada.

  `event_date`            DATE                    Tanggal pelaksanaan.

  `start_time`            TIME                    Waktu mulai.

  `end_time`              TIME, nullable          Waktu selesai jika
                                                  ditentukan.

  `location`              VARCHAR(200)            Lokasi kegiatan.

  `status`                VARCHAR(30)             Status publikasi,
                                                  misalnya draft atau
                                                  published.

  `created_at`            TIMESTAMP               Waktu data dibuat.

  `updated_at`            TIMESTAMP               Waktu data diperbarui.
  -----------------------------------------------------------------------

Field di atas adalah **usulan rancangan awal**, bukan daftar kolom yang
ditentukan secara rinci oleh soal. Penamaan dan tipe data dapat
disesuaikan ketika desain database dibuat.

### 6.3 Aturan bisnis agenda

1.  Hanya agenda dengan status `published` yang dapat dilihat pengunjung
    publik.
2.  Agenda yang masih berstatus `draft` hanya dapat dilihat dan dikelola
    admin.
3.  Judul, tanggal, waktu mulai, dan lokasi wajib diisi.
4.  Waktu selesai, jika diisi, harus lebih akhir daripada waktu mulai.
5.  Admin dapat menambah, melihat, mengubah, dan menghapus agenda.
6.  Agenda ditampilkan dengan informasi tanggal dan waktu yang mudah
    dibaca.
7.  Agenda yang telah lewat tetap dapat ditampilkan sebagai riwayat
    apabila diperlukan; pengaturan ini dapat ditentukan pada tahap
    implementasi.

## 7. Kebutuhan Nonfungsional

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Kriteria
  ----------------------- ----------------------- -----------------------
  NFR-01                  Responsif               Tampilan rapi pada
                                                  lebar layar 360 px dan
                                                  1366 px sesuai syarat
                                                  teknis soal.

  NFR-02                  Kemudahan penggunaan    Navigasi jelas, label
                                                  mudah dipahami, dan
                                                  informasi disusun
                                                  konsisten.

  NFR-03                  Kinerja                 Halaman utama dan
                                                  daftar agenda dapat
                                                  dimuat dengan wajar
                                                  pada lingkungan
                                                  pengujian.

  NFR-04                  Keamanan                Halaman admin
                                                  dilindungi autentikasi
                                                  dan validasi input
                                                  diterapkan pada
                                                  formulir.

  NFR-05                  Konsistensi desain      Menggunakan gaya
                                                  minimalis, bersih,
                                                  modern, serta palet
                                                  hijau sage dan krem.

  NFR-06                  Kompatibilitas          Dapat digunakan melalui
                                                  browser desktop dan
                                                  perangkat mobile
                                                  modern.

  NFR-07                  Pemeliharaan            Struktur kode dan
                                                  dokumentasi disusun
                                                  agar mudah diperiksa
                                                  dan dikembangkan.

  NFR-08                  Akses publik            Pengunjung dapat
                                                  membuka halaman publik
                                                  tanpa login.
  -----------------------------------------------------------------------

## 8. Teknologi dan Tools

Teknologi yang ditetapkan dalam soal UAS:

  Teknologi/alat        Penggunaan
  --------------------- -----------------------------------------------------
  Laravel 13            Framework aplikasi.
  Blade                 Template halaman.
  Tailwind CSS          Styling dan tata letak antarmuka.
  Alpine.js             Interaksi antarmuka sederhana.
  MySQL lokal           Database pada tahap pengembangan lokal.
  PostgreSQL Supabase   Database untuk lingkungan online.
  Vercel                Platform deployment yang ditentukan dalam soal.
  Google Stitch         Pembuatan dan revisi desain antarmuka.
  Antigravity IDE       Lingkungan kerja dan integrasi MCP Stitch.
  OpenCode              Agen bantu pengembangan sesuai instruksi praktikum.
  Git/GitHub            Version control dan penyimpanan repositori proyek.

**Catatan:** konfigurasi teknis deployment Laravel ke platform yang
ditentukan perlu diuji pada tahap implementasi. Dokumen ini mencatat
stack sesuai soal dan tidak menyatakan bahwa deployment telah berhasil
dilakukan.

## 9. Kebutuhan Halaman

Rancangan halaman publik: 1. Beranda. 2. Profil universitas. 3. Berita
kampus. 4. Detail berita. 5. Pengumuman. 6. Visi dan misi. 7. Program
studi. 8. Fasilitas. 9. Agenda kegiatan keagamaan. 10. Detail agenda
kegiatan.

Rancangan halaman admin: 1. Login. 2. Dashboard. 3. Daftar dan formulir
pengelolaan berita. 4. Daftar dan formulir pengelolaan pengumuman. 5.
Pengelolaan konten profil. 6. Daftar agenda kegiatan. 7. Form tambah dan
ubah agenda kegiatan.

Daftar halaman merupakan rancangan kebutuhan awal dan dapat disesuaikan
setelah pemetaan alur pengguna serta desain Google Stitch.

## 10. Kriteria Keberhasilan dan Kriteria Selesai

Produk dinyatakan memenuhi kebutuhan PRD apabila:

1.  Halaman publik portal dapat dibuka tanpa login.
2.  Fitur dasar portal tersedia: hero, sambutan, berita, pengumuman,
    visi-misi, program studi, fasilitas, dan footer.
3.  Modul agenda kajian dan jadwal kegiatan keagamaan tersedia pada
    halaman publik.
4.  Data agenda menggunakan sumber data utama `religious_events`.
5.  Admin dapat login dan mengakses halaman pengelolaan.
6.  Admin dapat melakukan CRUD agenda kegiatan.
7.  Perubahan data agenda yang dipublikasikan tercermin pada halaman
    publik.
8.  Agenda draft tidak ditampilkan kepada pengunjung publik.
9.  Tampilan diuji pada lebar 360 px dan 1366 px.
10. Antarmuka mengikuti identitas visual hijau sage dan krem dengan gaya
    minimalis, bersih, dan modern.
11. Struktur proyek, prompt, dan bukti pengerjaan disimpan sesuai
    kebutuhan praktikum.
12. Fitur yang dikembangkan dapat didemonstrasikan dan dijelaskan oleh
    mahasiswa.

## 11. Batasan dan Hal yang Belum Ditentukan

1.  Nomor proyek 6 menetapkan jenis institusi sebagai universitas
    berbasis keagamaan dengan modul agenda kajian dan jadwal kegiatan
    serta data utama `religious_events`.
2.  Nama Universitas Islam Banjarmasin, gaya desain, dan warna merupakan
    identitas proyek yang dipilih untuk pengerjaan ini.
3.  Nama pimpinan, alamat resmi, nomor kontak, logo resmi, daftar
    program studi, fasilitas, dan isi visi-misi belum diberikan sebagai
    data terverifikasi. Informasi tersebut tidak boleh diklaim sebagai
    fakta institusi nyata tanpa konfirmasi; untuk simulasi dapat
    digunakan konten contoh yang diberi penanda.
4.  Soal yang tersedia merinci tugas 1 sampai 8, walaupun petunjuk umum
    menyebut alur praktikum 1 sampai 12. Rincian praktikum 9 sampai 12
    tidak ditambahkan ke PRD sebagai instruksi resmi karena belum
    tercantum.
5.  PRD ini menjadi dasar untuk AGENTS.md, prompt desain, desain Stitch,
    dan pengembangan berikutnya. Perubahan kebutuhan harus dicatat agar
    tahap berikutnya tetap konsisten.

## 12. Referensi Acuan

-   Dokumen Soal Ujian Akhir Semester Praktik IMK, khususnya Bagian A
    (tugas wajib), Bagian B (Project 6), syarat teknis, rubrik
    penilaian, dan hasil pekerjaan yang dikumpulkan.
-   Identitas visual proyek yang dipilih: Universitas Islam Banjarmasin;
    gaya minimalis, bersih, dan modern; warna hijau sage dan krem.

------------------------------------------------------------------------

**Akhir dokumen PRD -- Praktikum 1**

Dokumen ini merupakan draft kebutuhan produk. Sebelum digunakan sebagai
dasar desain dan pengembangan, periksa kembali kelengkapan isi dan
sesuaikan apabila ada arahan tambahan dari dosen.
