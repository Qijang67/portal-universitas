# Prompt Desain Google Stitch
## Portal Universitas Islam Banjarmasin – Project 6

Gunakan prompt ini sebagai dasar pembuatan desain di Google Stitch. Hasil desain harus mengikuti kebutuhan pada `docs/PRD.md`.

---

## Prompt utama

Rancang sebuah website portal institusi perguruan tinggi bernama **Universitas Islam Banjarmasin**. Ini adalah proyek simulasi akademik untuk universitas berbasis keagamaan. Buat desain UI/UX yang **minimalis, bersih, modern, profesional, hangat, dan mudah digunakan**.

### A. Identitas visual
- Warna utama: hijau sage dan krem.
- Gunakan hijau sage untuk elemen identitas, tombol utama, aksen, dan penanda aktif.
- Gunakan krem atau off-white sebagai latar yang hangat dan nyaman dibaca.
- Gunakan warna teks gelap dengan kontras yang memadai.
- Gunakan tipografi sans-serif modern yang mudah dibaca.
- Terapkan white space yang cukup, grid rapi, sudut komponen yang konsisten, dan ikon sederhana.
- Hindari ornamen berlebihan, tampilan padat, efek neon, gradien mencolok, dan animasi yang tidak perlu.
- Nuansa keislaman disampaikan secara halus melalui identitas konten dan elemen visual yang sederhana, bukan dekorasi yang memenuhi halaman.

### B. Pengguna dan tujuan
Desain ditujukan untuk masyarakat umum, calon mahasiswa, mahasiswa, dosen, dan sivitas akademika. Pengunjung harus dapat menemukan profil universitas, berita, pengumuman, program studi, fasilitas, serta agenda kajian dan kegiatan keagamaan dengan cepat.

### C. Halaman publik yang harus dirancang

Buat halaman dan komponen berikut secara konsisten:

1. **Beranda**
   - Header dengan logo/wordmark konseptual, nama universitas, navigasi, dan tombol ajakan bertindak.
   - Hero section dengan judul utama yang kuat, deskripsi singkat, tombol menuju profil dan agenda, serta visual kampus yang relevan.
   - Bagian sambutan pimpinan dengan ruang foto, nama, jabatan, dan kutipan sambutan. Gunakan placeholder, jangan mengarang nama pimpinan.
   - Ringkasan berita terbaru.
   - Ringkasan pengumuman.
   - Cuplikan visi dan misi.
   - Ringkasan program studi.
   - Ringkasan fasilitas kampus.
   - Bagian agenda kajian dan kegiatan keagamaan yang menonjol.
   - Footer berisi navigasi, kontak placeholder, dan identitas universitas.

2. **Halaman Agenda Kegiatan Keagamaan**
   - Judul halaman dan pengantar singkat.
   - Daftar agenda dalam kartu yang mudah dipindai.
   - Setiap kartu menampilkan judul, kategori, tanggal, waktu, lokasi, dan narasumber jika tersedia.
   - Bedakan agenda mendatang dan agenda yang telah selesai dengan label yang jelas.
   - Sediakan pencarian atau filter sederhana jika sesuai dengan ruang desain.
   - Sediakan tampilan kosong yang informatif ketika belum ada agenda.

3. **Halaman Detail Agenda**
   - Judul kegiatan, kategori, tanggal, waktu, lokasi, narasumber, dan deskripsi.
   - Tombol kembali ke daftar agenda.
   - Informasi harus mudah dibaca pada layar kecil.

4. **Halaman Berita**
   - Daftar berita dengan gambar, kategori, tanggal, judul, ringkasan, dan tautan detail.
   - Halaman detail berita dengan hierarki teks yang nyaman dibaca.

5. **Halaman Profil**
   - Profil singkat universitas.
   - Visi dan misi.
   - Sambutan pimpinan.
   - Gunakan placeholder untuk informasi resmi yang belum disediakan.

6. **Halaman Program Studi dan Fasilitas**
   - Tampilkan informasi dalam kartu atau daftar yang konsisten.
   - Jangan menciptakan nama program studi atau fasilitas seolah-olah merupakan data resmi. Gunakan label konten contoh bila diperlukan.

7. **Halaman Pengumuman**
   - Daftar pengumuman dengan tanggal, kategori, judul, ringkasan, dan status penting bila relevan.

### D. Area admin
Rancang tampilan admin yang terpisah secara visual dari halaman publik, tetapi tetap memakai identitas warna yang sama.

Buat rancangan:
1. Halaman login admin.
2. Dashboard admin dengan ringkasan jumlah berita, pengumuman, dan agenda.
3. Halaman daftar agenda dengan tabel yang menampilkan judul, tanggal, lokasi, status, dan tindakan.
4. Form tambah agenda.
5. Form edit agenda.
6. Dialog konfirmasi hapus.

Form agenda memuat:
- Judul kegiatan.
- Kategori.
- Deskripsi.
- Narasumber (opsional).
- Tanggal.
- Waktu mulai.
- Waktu selesai (opsional).
- Lokasi.
- Status publikasi: draft atau published.

Pastikan tindakan tambah, ubah, hapus, dan perubahan status terlihat jelas. Ini merupakan rancangan antarmuka; jangan mengklaim backend sudah berfungsi.

### E. Komponen dan perilaku UI
- Header dan footer konsisten.
- Navigasi aktif terlihat.
- Tombol utama dan sekunder memiliki perbedaan visual yang jelas.
- Kartu berita, pengumuman, program studi, fasilitas, dan agenda menggunakan pola yang konsisten.
- Form memiliki label, petunjuk, dan tampilan validasi.
- Tabel admin tetap terbaca pada layar kecil; gunakan pendekatan responsif yang sesuai.
- Sediakan hover, focus, active, loading, empty, dan error states yang relevan.
- Perhatikan aksesibilitas: kontras warna, ukuran teks, label form, dan area klik.

### F. Responsivitas
Buat desain responsif dengan dua target pemeriksaan utama:
- Mobile: lebar 360 px.
- Desktop: lebar 1366 px.

Pada mobile, ubah navigasi menjadi menu ringkas, susun kartu menjadi satu kolom bila diperlukan, jaga ukuran teks dan tombol agar nyaman disentuh, dan hindari horizontal overflow.

### G. Arahan hasil desain
- Buat satu sistem desain yang konsisten untuk seluruh halaman.
- Prioritaskan kejelasan informasi dan kemudahan navigasi.
- Modul agenda kegiatan keagamaan harus mudah ditemukan dari beranda dan navigasi utama karena merupakan fitur khusus Project 6.
- Gunakan konten contoh berbahasa Indonesia yang wajar.
- Gunakan placeholder untuk nama pimpinan, alamat, kontak, logo, visi-misi, program studi, dan fasilitas yang belum terverifikasi.
- Jangan menambahkan fitur transaksi, pembayaran, pendaftaran online, atau portal akademik internal karena tidak termasuk ruang lingkup PRD saat ini.
- Hasilkan desain yang realistis untuk diimplementasikan menggunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js.

**Hasil yang diharapkan:** rancangan UI portal publik dan area admin yang konsisten, responsif, modern, serta sesuai dengan PRD Universitas Islam Banjarmasin.

---

## Checklist setelah prompt dijalankan

1. Apakah identitas hijau sage dan krem diterapkan konsisten?
2. Apakah halaman beranda memuat seluruh fitur dasar portal?
3. Apakah agenda kajian dan kegiatan keagamaan terlihat jelas?
4. Apakah halaman daftar dan detail agenda tersedia?
5. Apakah area admin memiliki daftar, form tambah, form edit, dan hapus agenda?
6. Apakah placeholder digunakan untuk data kampus yang belum diverifikasi?
7. Apakah desain terbaca pada lebar 360 px dan 1366 px?
8. Apakah komponen dan navigasi konsisten antarhalaman?

## Catatan revisi Stitch

Setelah desain pertama dihasilkan, lakukan minimal dua putaran revisi sesuai instruksi UAS. Catat setiap revisi pada dokumen terpisah atau bagian dokumentasi, misalnya:
- Revisi 1: perbaikan hierarki beranda, navigasi, dan penonjolan modul agenda.
- Revisi 2: penyempurnaan responsivitas mobile, keterbacaan kartu, dan konsistensi komponen.

Catatan di atas adalah contoh aspek yang dapat diperiksa. Isi daftar revisi akhir harus sesuai dengan perubahan yang benar-benar dilakukan pada desain Stitch.
