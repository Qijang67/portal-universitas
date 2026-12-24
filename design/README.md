# Hasil Ekspor Desain Google Stitch — Portal Universitas Islam Banjarmasin

Folder ini berisi salinan hasil ekspor desain asli dari proyek Google Stitch **Portal Universitas Islam Banjarmasin** (`projects/17515342878668037921`). Desain asli di Google Stitch tidak diubah.

> **Catatan keamanan:** Tidak ada API key, token, kredensial, `.env`, atau URL bertanda tangan (`downloadUrl`) yang disimpan di folder ini.

## Ringkasan Sumber
- **Nama Proyek:** Portal Universitas Islam Banjarmasin
- **Project ID:** `17515342878668037921`
- **Tipe Proyek:** `DESIGN_V2`
- **Tanggal Ekspor:** 24 Desember 2026

## Struktur Folder

### 1. Halaman / Screens (`screens/`)
| Folder | Judul di Stitch | ID Screen | Perangkat & Ukuran | File |
|---|---|---|---|---|
| `screens/beranda-desktop/` | Beranda (Desktop 1366px) | `node_7465060809268778532` | DESKTOP (`1366 × 3503 px`) | `index.html` |
| `screens/beranda-mobile/` | Beranda (Mobile 360px) | `node_16682622915525982990` | MOBILE (`390 × 3235 px`)* | `index.html` |
| `screens/agenda-keagamaan-desktop/` | Agenda Kegiatan Keagamaan (Desktop) | `node_7283123206565815025` | DESKTOP (`1366 × 1264 px`) | `index.html` |

*\*Pada metadata Stitch, lebar kanvas layar mobile tercatat `390 px` meskipun judulnya `Beranda (Mobile 360px)`. Saat implementasi Laravel/Blade + Tailwind CSS, pastikan tetap responsif dan rapi pada lebar `360 px` sesuai `docs/PRD.md`.*

> **Catatan screenshot per-halaman:** Field `screenshot` pada masing-masing screen kosong (`{}`) di respons MCP Stitch (`list_screens` & `get_screen`), sehingga yang tersedia dari API adalah kode HTML lengkap (`htmlCode`), thumbnail proyek (`project-thumbnail.png`), dan gambar JPEG yang tersemat (base64) di dalam HTML.

### 2. Design System (`design-system/`)
- `design-system/DESIGN.md` — Spesifikasi lengkap sistem desain (warna hijau sage & krem, tipografi Red Hat Display & Commissioner, spacing, shape, motion, strategi konten).
- `design-system/tokens.json` — Design tokens terstruktur dalam format JSON.
- `design-system/components/` — Cuplikan HTML komponen kanonik dari Stitch:
  - `button.html` (Primary, Primary Disabled, Secondary, Destructive, Icon, With Icon)
  - `card.html` (Elevated, Action, Interactive)
  - `input-field.html` (Text, Error, With Icon)
  - `modal.html` (Standard, Alert, Drawer)
  - `table.html` (Standard, Interactive, Selectable)

### 3. Aset (`assets/`)
- `assets/project-thumbnail.png` — Thumbnail proyek dari Stitch (`2560 × 1600 px`, PNG).
- `assets/extracted-images/` — Gambar JPEG unik yang diekstrak dari data base64 di dalam HTML `beranda-desktop` (2 gambar di `beranda-mobile` memiliki SHA-256 identik sehingga dideduplikasi):
  - `beranda-desktop-img-1.jpg` — Lingkungan halaman utama kampus Universitas Islam Banjarmasin yang tenang dan asri (juga dipakai di `beranda-mobile`)
  - `beranda-desktop-img-2.jpg` — Suasana seminar akademik di aula kampus (juga dipakai di `beranda-mobile`)
  - `beranda-desktop-img-3.jpg` — Ruang baca perpustakaan pusat kampus

### 4. Metadata (`project-metadata.json`)
Ringkasan metadata proyek, daftar screen, komponen design system, dan inventaris gambar hasil ekstraksi.
