# Prompt Frontend — Portal Universitas Islam Banjarmasin

**Dokumen:** `docs/prompt-frontend.md`  
**Tahap:** Praktikum 8 — Implementasi Frontend Publik  
**Status:** Catatan prompt yang benar-benar digunakan saat implementasi  
**Acuan:** `AGENTS.md`, `docs/PRD.md`, `docs/prompt-desain.md`, `design/`

> Dokumen ini mencatat rangkaian instruksi (prompt) yang benar-benar diberikan dan dijalankan pada tahap frontend. Tidak ada prompt fiktif atau instruksi yang belum dieksekusi yang ditambahkan ke sini.

---

## 1. Tujuan Pengembangan Frontend

Prompt awal yang diberikan pengguna:

> "Laravel 13.49.0 berhasil terpasang. Saya memilih melanjutkan pembangunan frontend terlebih dahulu tanpa migrasi database. Ketentuan: 1. Gunakan Laravel 13, Blade, Tailwind CSS v4, Vite, dan Alpine.js. 2. Jangan menjalankan migrasi atau seeder dahulu. 3. Jangan mengubah konfigurasi database .env. 4. Jangan menghapus atau menimpa file desain Stitch. 5. Pertahankan identitas Portal Universitas Islam Banjarmasin. 6. Bangun halaman publik berdasarkan docs/PRD.md dan desain dalam folder design/. 7. Gunakan data simulasi sementara dan beri penanda Data Contoh Simulasi jika diperlukan. 8. Pastikan halaman responsif pada 360px dan 1366px. Mulai dengan menyusun struktur halaman, route, layout Blade, dan komponen bersama. Sebelum implementasi, tampilkan rencana file yang akan dibuat atau diubah."

Setelah rencana file A–G disajikan, pengguna memberikan persetujuan dan instruksi pelaksanaan:

> "Rencana implementasi frontend DISETUJUI. Silakan mulai implementasi sesuai daftar file dan prinsip A–G yang sudah direncanakan. Catatan wajib: 1. Pertahankan seluruh file AGENTS.md, README.md, .env, .gitignore, docs/, dan design/. 2. Salin aset Stitch ke public/images/, jangan memindahkan atau menghapus sumbernya. 3. Jangan mengubah database, migrasi, composer.json, atau membuat area admin. 4. Gunakan data simulasi dengan label yang jelas. 5. Jangan menampilkan agenda draft pada halaman publik maupun detail agenda. 6. Pastikan seluruh route publik dapat dibuka. 7. Pastikan desain responsif pada 360px dan 1366px. 8. Gunakan Blade, Tailwind CSS v4, Vite, dan Alpine.js. 9. Jangan melakukan git commit atau git push dahulu. Setelah implementasi selesai: jalankan npm run build, php artisan route:list, php artisan view:cache; laporkan semua file yang dibuat dan diubah; laporkan hasil pengujian dan kendala jika ada; pastikan file lama tetap utuh. Mulai implementasi sekarang."

Tujuan hasil akhir: menghadirkan portal informasi publik institusi yang minimalis, bersih, modern, dapat dibuka tanpa login, dengan **agenda kajian dan jadwal kegiatan keagamaan sebagai modul pembeda** yang terlihat jelas pada beranda dan halaman tersendiri.

---

## 2. Teknologi yang Digunakan

Sesuai ketentuan soal UAS (`AGENTS.md` dan `docs/PRD.md` §8) serta persetujuan pengguna:

| Teknologi | Penerapan nyata pada frontend |
|---|---|
| **Laravel 13** (`13.49.0`) | Routing `routes/web.php`, controller `App\Http\Controllers\Portal\*`, data simulasi `App\Support\PortalSampleData` |
| **Blade** | `resources/views/layouts/public.blade.php`, 11 komponen bersama di `resources/views/components/`, 9 view di `resources/views/public/` |
| **Tailwind CSS v4** | CSS-first `@theme` di `resources/css/app.css` (bukan `tailwind.config.js`), plugin `@tailwindcss/vite` |
| **Vite 8** | `vite.config.js`, `npm run build`, `@vite(...)` di layout |
| **Alpine.js** | `npm install alpinejs`, `Alpine.start()` di `resources/js/app.js`, data `mobileMenu()` dan `agendaFilter()` |

Sengaja **tidak** dipakai/diubah pada tahap ini: migrasi & seeder, `DB_CONNECTION`, `composer.json`, area admin, git commit/push.

---

## 3. Acuan PRD dan Desain Google Stitch

### 3.1 Acuan PRD (`docs/PRD.md`)
- Fitur publik **PUB-01 sampai PUB-10**: beranda/hero, sambutan pimpinan, berita + detail, pengumuman, visi-misi, program studi, fasilitas, agenda keagamaan, detail agenda, footer.
- Modul khusus Project 6 **`religious_events`** (§6): judul, kategori, deskripsi, tanggal, waktu mulai/selesai, lokasi, narasumber bila tersedia, status publikasi; hanya `published` yang terlihat publik.
- Kebutuhan nonfungsional **NFR-01** (360 px & 1366 px), **NFR-02** (kemudahan penggunaan), **NFR-05** (minimalis, hijau sage & krem), **NFR-08** (akses publik tanpa login).
- Kriteria selesai §10 butir 1–3, 8–11.

### 3.2 Acuan Desain Google Stitch (`design/`)
Proyek Stitch `17515342878668037921` (ekspor 24 Desember 2026), tidak diubah:

| Sumber | Penggunaan pada implementasi |
|---|---|
| `design/screens/beranda-desktop/index.html` | Urutan 5 blok beranda: Hero → Agenda Kegiatan Keagamaan → Sambutan & Visi-Misi → Berita & Pengumuman → Prodi & Fasilitas |
| `design/screens/beranda-mobile/index.html` | Tata letak mobile; **dilengkapi** blok visi-misi, prodi, dan fasilitas yang belum ada di kanvas mobile Stitch |
| `design/screens/agenda-keagamaan-desktop/index.html` | Halaman agenda: bar pencarian, filter status (Semua/Mendatang/Selesai), dropdown kategori, grid kartu, empty state |
| `design/design-system/DESIGN.md`, `tokens.json` | Palet sage `#42644D` & krem `#FAF9F6`, status hijau/kuning/merah, font **Red Hat Display** + **Commissioner** + **Material Symbols Outlined**, radius 8/12/16/full, spacing gutter 4–32 px & section 56/32 px, durasi 150/220 ms |
| `design/design-system/components/*.html` | 5 sticker sheet kanonik: `button`, `card`, `input-field`, `modal`, `table` → diwujudkan sebagai komponen Blade |
| `design/assets/extracted-images/*.jpg` | **Disalin** (tanpa memindahkan/menghapus sumber) ke `public/images/campus-hero.jpg`, `news-seminar.jpg`, `news-library.jpg` |

**Penyesuaian yang disetujui pengguna:** teks header Stitch "Portal Resmi Akademik & Kegiatan Keagamaan" diganti menjadi **"Universitas Islam Banjarmasin"** + sub-teks *"Simulasi Portal Akademik & Kegiatan Keagamaan"* agar tidak mengklaim identitas resmi. Kanvas mobile Stitch berukuran 390 px meski berjudul 360 px, sehingga implementasi tetap diuji terhadap **360 px** sesuai PRD.

---

## 4. Daftar Halaman Publik

Sembilan route publik (`routes/web.php`, prefix nama `portal.`):

| Route | Nama route | Controller | View |
|---|---|---|---|
| `/` | `portal.home` | `HomeController@index` | `public.home` |
| `/profil` | `portal.profile` | `ProfileController@index` | `public.profile.index` |
| `/berita` | `portal.news.index` | `NewsController@index` | `public.news.index` |
| `/berita/{slug}` | `portal.news.show` | `NewsController@show` | `public.news.show` |
| `/pengumuman` | `portal.announcements.index` | `AnnouncementController@index` | `public.announcements.index` |
| `/program-studi` | `portal.programs.index` | `ProgramController@index` | `public.programs.index` |
| `/fasilitas` | `portal.facilities.index` | `FacilityController@index` | `public.facilities.index` |
| `/agenda-keagamaan` | `portal.agenda.index` | `AgendaController@index` | `public.agenda.index` |
| `/agenda-keagamaan/{slug}` | `portal.agenda.show` | `AgendaController@show` | `public.agenda.show` |

Sambutan pimpinan dan visi-misi tampil pada beranda **dan** halaman profil; footer tampil di seluruh halaman melalui layout bersama. `resources/views/welcome.blade.php` dari skeleton sengaja dipertahankan namun tidak dipakai route `/`.

---

## 5. Komponen Antarmuka

Shell: `resources/views/layouts/public.blade.php` — `<head>` memuat Google Fonts (Red Hat Display, Commissioner, Material Symbols Outlined) dan `@vite`, menyertakan header/footer, `@yield('content')`, `@stack('scripts')`.

| Komponen Blade | Peran |
|---|---|
| `site-header` | Sticky `h-[68px] sm:h-[80px]`, nav desktop `lg:flex`, CTA "Lihat Agenda", drawer mobile Alpine `min-h-[44px]`, `aria-current="page"` |
| `site-footer` | 3 kolom desktop / tumpuk mobile, navigasi, "Kontak Placeholder", tautan "Masuk Area Admin (Segera)", catatan simulasi |
| `button` | Props `variant` (`primary`, `secondary`, `destructive`), `href`, `icon`, `type`; `min-h-[44px]`, fokus ring sage |
| `badge` | Props `variant` (`category`, `upcoming`, `done`, `important`, `simulation`, `draft`); pill `rounded-full` |
| `card` | Props `variant` (`elevated`, `action`, `interactive`, `soft`); `rounded-md`, border `light-outline-variant` |
| `section-heading` | Eyebrow, judul `headline`, deskripsi, slot aksi kanan |
| `event-card` | Kartu agenda: kategori, status Mendatang/Telah Selesai, judul, `<dl>` tanggal/waktu/lokasi/narasumber, tautan detail; atribut `data-agenda-item`, `data-status`, `data-category` |
| `news-card` | Gambar + kategori + tanggal + ringkasan + "Baca Selengkapnya" |
| `announcement-card` | Tanggal, kategori, judul, ringkasan, badge "Penting" bila relevan |
| `empty-state` | Tampilan kosong informatif + slot aksi reset |
| `simulation-note` | Penanda **"Data Contoh Simulasi"** (ringkas / lengkap) |

Token di `resources/css/app.css` memetakan `tokens.json` ke `@theme` Tailwind v4 (`--color-*`, `--font-*`, `--text-*`, `--radius-*`, `--spacing-*`) serta kelas `.site-container`, `.focus-ring`, `.material-symbols-outlined`, dan aturan `[hidden], [x-cloak] { display: none !important; }`.

---

## 6. Modul Agenda Kegiatan Keagamaan

Sumber data sementara: `App\Support\PortalSampleData::religiousEvents()` — **4 agenda `published` + 1 agenda `draft`** (`rapat-persiapan-kajian-ramadan-draft`) khusus untuk menguji hak akses. Struktur field mengikuti usulan `docs/PRD.md` §6.2: `slug`, `title`, `category`, `description`, `speaker` (nullable), `event_date`, `start_time`, `end_time` (nullable), `location`, `status`.

Aturan yang diterapkan:
1. `publishedReligiousEvents()` memfilter **hanya `status === 'published'`**, mengurutkan agenda mendatang lebih dulu lalu riwayat, dipakai beranda, daftar, dan detail.
2. `AgendaController@show` memanggil `findPublishedEvent($slug)` dan `abort(404)` bila tidak ditemukan → **agenda `draft` menghasilkan 404**, tidak muncul di daftar maupun detail.
3. Status tampilan `upcoming` / `done` dihitung dari `event_date` terhadap tanggal saat ini; tanggal contoh disesuaikan dengan 24 Des 2026 (mendatang Jan 2027, selesai Des 2025).
4. Interaksi Alpine `agendaFilter()` di `resources/js/app.js`: pencarian bebas (`query`), filter status (`all`/`upcoming`/`done`), filter kategori, penghitung hasil `aria-live="polite"`, empty state, dan tombol reset.

Modul ini ditampilkan sebagai **Modul Unggulan** pada beranda (banner agenda pilihan + 3 kartu) dan memiliki halaman daftar + detail tersendiri.

---

## 7. Ketentuan Responsivitas 360 px dan 1366 px

- `<meta name="viewport" content="width=device-width, initial-scale=1.0">` di layout.
- `.site-container`: `max-width: 1200px`, padding `16px` di mobile → `24px` mulai `sm` (640 px).
- Grid `grid-cols-1` pada mobile, bertingkat `sm:grid-cols-2`, `md:grid-cols-2`, `lg:grid-cols-3` / `lg:grid-cols-12` pada desktop.
- Navigasi desktop `lg:flex`, diganti drawer `lg:hidden` yang dikendalikan Alpine `mobileMenu()`; tombol menu `w-[44px] h-[44px]`.
- Kontrol interaktif (tombol, input, select, tautan utama) minimal `min-h-[44px]`; angka memakai `tabular-nums`.
- Header memakai `min-w-0` dan `break-words` pada brand agar nama + tagline tidak memicu overflow horizontal di 360 px.
- Tipografi responsif: `text-display-lg-mobile sm:text-display-lg`, `text-headline-lg-mobile sm:text-headline-lg`, `text-label-lg sm:text-title-lg`.
- Tidak ada lebar tetap melebihi 360 px pada komponen; warna dan hierarki konsisten di kedua lebar.

---

## 8. Ketentuan Keamanan dan Data Simulasi

- **Identitas simulasi:** penggunaan "Universitas Islam Banjarmasin" sebagai identitas proyek UAS; **tanpa** klaim "Portal Resmi", tanpa logo resmi, tanpa klaim alamat/pimpinan/prodi/fasilitas terverifikasi.
- **Penanda data:** seluruh halaman menampilkan label **"Data Contoh Simulasi"**; komponen `simulation-note` dan `badge variant="simulation"` dipakai konsisten. Kontak footer diberi label **"Kontak Placeholder"** (`Jl. [Alamat Kampus Placeholder]`, `info@uib-simulasi.ac.id`, `(0511) 000-0000`), pimpinan `Prof. Dr. [Nama Pimpinan Placeholder]`, program studi `Contoh Program Studi`, fasilitas `Contoh Fasilitas`.
- **Hak akses:** seluruh 9 route publik dapat dibuka tanpa login; area admin belum dibuat pada tahap ini dan tautan footer "Masuk Area Admin (Segera)" dinonaktifkan (`aria-disabled="true"`).
- **Kerahasiaan:** `.env`, `APP_KEY`, API key, dan password tidak pernah ditampilkan atau dimasukkan ke Git; `.gitignore` memuat `.env`, `.env.*`, `!.env.example`, `node_modules/`, `vendor/`, `.DS_Store` + aturan Laravel.
- **Integritas file lama:** `AGENTS.md`, `README.md`, `docs/PRD.md`, `docs/prompt-desain.md`, seluruh `design/`, serta sumber aset Stitch tidak diubah atau dihapus; aset hanya **disalin** ke `public/images/`.
- **Batasan tahap:** tanpa migrasi/seeder, tanpa perubahan `DB_CONNECTION` atau `composer.json`, tanpa git commit/push. Untuk pengujian HTTP, `SESSION_DRIVER` di `.env` lokal kemudian diubah ke `file` (sesuai persetujuan terpisah) agar tidak bergantung pada `pdo_sqlite` yang tidak tersedia; `.env.example` tetap `database`.
