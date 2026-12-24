# AGENTS.md
# Panduan Agen – Portal Universitas Islam Banjarmasin

## 1. Identitas Proyek
- Nama proyek: Portal Universitas Islam Banjarmasin
- Nomor proyek UAS: 6
- Jenis institusi pada pembagian tugas: Universitas berbasis keagamaan
- Modul khusus wajib: Agenda kajian dan jadwal kegiatan keagamaan
- Data utama modul khusus: `religious_events`
- Gaya visual: minimalis, bersih, dan modern
- Warna utama: hijau sage dan krem

Nama universitas merupakan identitas proyek untuk simulasi akademik. Jangan menyatakan informasi institusi sebagai fakta resmi apabila belum diberikan atau diverifikasi.

## 2. Tujuan Produk
Bangun portal institusi perguruan tinggi yang menyajikan informasi kampus kepada pengunjung publik dan menyediakan area admin untuk mengelola konten. Modul agenda kajian dan kegiatan keagamaan harus menjadi fitur pembeda yang terlihat pada halaman publik dan dapat dikelola melalui CRUD admin.

## 3. Acuan Utama
- `docs/PRD.md` adalah sumber kebutuhan produk utama.
- Jika instruksi lain bertentangan dengan PRD atau ketentuan resmi UAS, tandai konflik dan minta konfirmasi; jangan diam-diam mengubah kebutuhan.
- Jangan menambahkan fitur besar di luar ruang lingkup tanpa alasan dan persetujuan.
- Tugas yang dirinci dalam dokumen UAS yang tersedia mencakup tugas 1–8. Jangan mengarang rincian resmi tugas 9–12.

## 4. Stack dan Tools Wajib
Gunakan teknologi sesuai ketentuan UAS:
- Laravel 13
- Blade
- Tailwind CSS
- Alpine.js
- MySQL untuk pengembangan lokal
- PostgreSQL melalui Supabase untuk lingkungan online
- Vercel sebagai platform online yang ditentukan dalam soal
- Google Stitch untuk desain UI
- Antigravity IDE untuk lingkungan kerja dan integrasi MCP Stitch
- OpenCode sebagai agen bantu pengembangan
- Git/GitHub untuk version control

Jangan mengganti stack wajib dengan framework lain tanpa persetujuan.

## 5. Fitur Portal

### Halaman publik
- Hero/beranda
- Sambutan pimpinan
- Berita kampus dan detail berita
- Pengumuman
- Visi dan misi
- Program studi
- Fasilitas
- Agenda kajian dan jadwal kegiatan keagamaan
- Detail agenda
- Footer

### Area admin
- Login dan logout admin
- Dashboard
- Pengelolaan berita
- Pengelolaan pengumuman
- Pengelolaan konten profil portal sesuai kebutuhan
- CRUD agenda kegiatan keagamaan
- Pengaturan status publikasi agenda

### Aturan modul `religious_events`
- Hanya agenda berstatus `published` yang terlihat oleh pengunjung publik.
- Agenda `draft` hanya dapat dilihat dan dikelola admin.
- Data agenda setidaknya dirancang untuk memuat judul, kategori, deskripsi, tanggal, waktu, lokasi, dan narasumber jika tersedia.
- Validasi input wajib diterapkan.
- Waktu selesai, jika diisi, harus lebih akhir daripada waktu mulai.
- Nama tabel utama yang ditentukan soal adalah `religious_events`. Nama field rinci merupakan rancangan implementasi dan dapat disesuaikan.

## 6. Panduan Desain
- Gunakan gaya minimalis, bersih, modern, dan mudah dibaca.
- Palet utama: hijau sage dan krem.
- Gunakan ruang kosong/white space yang cukup, hierarki tipografi yang jelas, dan komponen yang konsisten.
- Hindari tampilan terlalu ramai, ornamen berlebihan, gradien mencolok, atau animasi yang mengganggu.
- Desain harus responsif dan tetap rapi pada lebar 360 px dan 1366 px.
- Gunakan konten contoh yang realistis tetapi tandai sebagai data simulasi bila belum diverifikasi.
- Jangan membuat logo resmi atau klaim identitas resmi seolah-olah telah disahkan.

## 7. Hak Akses dan Keamanan
- Halaman publik dapat diakses tanpa login.
- Halaman admin wajib dilindungi autentikasi.
- Pengunjung publik hanya dapat membaca konten yang dipublikasikan.
- Jangan pernah menampilkan password, API key, token, atau isi `.env`.
- Jangan menambahkan file rahasia ke Git.
- Validasi dan sanitasi input pada form.
- Jangan membuat kredensial admin permanen yang mudah ditebak.

## 8. Panduan Implementasi
- Ikuti pola dan konvensi Laravel.
- Pisahkan tampilan, logika aplikasi, dan akses data secara terstruktur.
- Gunakan Blade untuk template, Tailwind CSS untuk styling, dan Alpine.js untuk interaksi ringan.
- Jangan mengklaim fitur telah berfungsi sebelum diuji.
- Jangan menghapus atau menimpa file yang sudah ada tanpa memeriksa isinya.
- Pertahankan konsistensi nama, navigasi, warna, dan komponen antarhalaman.
- Jika ada informasi yang belum tersedia, gunakan placeholder yang jelas atau tanyakan; jangan mengarang fakta kampus.

## 9. Dokumentasi dan Bukti Praktikum
- Simpan PRD di `docs/PRD.md`.
- Simpan prompt desain di `docs/prompt-desain.md`.
- Simpan prompt frontend pada file terpisah ketika tahapnya tiba.
- Simpan screenshot dan daftar revisi di dalam `docs/`.
- Catat perubahan penting agar hasil tiap praktikum dapat ditelusuri.
- Pastikan hasil kerja dapat dijelaskan oleh mahasiswa saat demo.

## 10. Kriteria Kualitas
Sebelum menyatakan pekerjaan selesai, periksa:
1. Kesesuaian dengan `docs/PRD.md`.
2. Kelengkapan fitur dasar portal.
3. Keberadaan modul `religious_events` pada halaman publik dan CRUD admin.
4. Konsistensi desain minimalis hijau sage dan krem.
5. Responsivitas pada 360 px dan 1366 px.
6. Akses publik dan admin sesuai hak akses.
7. Tidak ada rahasia atau kredensial di repositori.
8. Dokumentasi dan bukti praktikum tersimpan.

Jika menemukan kekurangan, jelaskan secara spesifik dan usulkan perbaikan sebelum menyatakan selesai.
