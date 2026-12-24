---
name: "Universitas Islam Banjarmasin — Design System"
description: "Minimalist, warm, and professional design system for Universitas Islam Banjarmasin using sage green and warm cream."
---

## Overview

Sistem desain **Universitas Islam Banjarmasin** dirancang untuk menghadirkan portal institusi pendidikan tinggi berbasis keagamaan yang tenang, modern, profesional, dan hangat. Sasaran penggunanya meliputi masyarakat umum, calon mahasiswa, mahasiswa aktif, dosen, serta sivitas akademika dan pengelola konten di area admin.

Gaya visual memadukan **Minimalism** dan **Corporate / Modern**: ruang putih yang lega, tata letak grid yang rapi, sudut komponen yang konsisten, serta tipografi sans-serif modern yang nyaman dibaca di layar desktop (`1366px`) maupun mobile (`360px`). Nuansa keislaman disampaikan secara halus melalui pilihan warna alam yang teduh, hierarki konten yang tertib, dan identitas visual yang bersahaja—tanpa ornamen berlebihan, efek neon, atau gradien mencolok.

### Do's and Don'ts

- **Do:** Gunakan latar krem hangat (`light-surface`, `light-surface-container-low`) untuk kenyamanan baca dan hijau sage (`light-primary`, `light-primary-container`) untuk elemen identitas, tombol utama, aksen, dan penanda navigasi aktif.
- **Do:** Pertahankan hierarki tipografi yang jelas, kontras teks gelap di atas latar terang (`light-on-surface` di atas `light-surface`), serta area klik minimal `44px` pada kontrol mobile.
- **Don't:** Jangan menggunakan efek neon, gradien mencolok, `backdrop-blur` / glassmorphism, bayangan berat, atau ornamen dekoratif berlebihan yang memenuhi halaman.
- **Don't:** Jangan mengarang nama pimpinan, program studi resmi, atau kontak institusi seolah data final—gunakan label placeholder yang jelas dan wajar.

## Colors

Palet warna berpusat pada **Hijau Sage** sebagai warna identitas institusi yang meneduhkan dan berwibawa, dipadukan dengan **Krem Hangat (Off-White)** sebagai kanvas utama yang ramah mata, serta **Teks Gelap** dengan kontras tinggi untuk keterbacaan optimal.

- **Primary (`#42644D` / `#5A7D65`):** Digunakan untuk tombol utama, tautan aktif, penanda tab/navigasi aktif, dan aksen identitas kampus.
- **Surface & Background (`#FAF9F6`, `#F4F4F0`, `#FFFFFF`):** Latar krem lembut untuk halaman dan kontainer kartu yang bersih tanpa kesan kaku.
- **Semantic Status:** Warna status (`error`, `success`, `warning`) digunakan murni untuk penanda status publikasi (Published/Draft), kategori penting, dan umpan balik validasi form.

```yaml
colors:
  success: "#2E6B47"
  on-success: "#FFFFFF"
  success-container: "#D7F0DF"
  on-success-container: "#144228"
  warning: "#8C5A1B"
  on-warning: "#FFFFFF"
  warning-container: "#FBE6C9"
  on-warning-container: "#523107"
  light:
    primary: "#42644D"
    on-primary: "#FFFFFF"
    primary-container: "#5A7D65"
    on-primary-container: "#FAFFF7"
    secondary: "#546257"
    on-secondary: "#FFFFFF"
    secondary-container: "#D4E4D6"
    on-secondary-container: "#26332A"
    tertiary: "#7D5055"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#99686D"
    on-tertiary-container: "#FFFDFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9F6"
    on-background: "#1A1C1A"
    surface: "#FAF9F6"
    surface-dim: "#DADAD7"
    surface-bright: "#FAF9F6"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F4F0"
    surface-container: "#EEEEEA"
    surface-container-high: "#E8E8E5"
    surface-container-highest: "#E2E3DF"
    on-surface: "#1A1C1A"
    surface-variant: "#DEE4DC"
    on-surface-variant: "#424843"
    outline: "#727972"
    outline-variant: "#C2C8C1"
    inverse-surface: "#2F312F"
    inverse-on-surface: "#F1F1ED"
    inverse-primary: "#AAD0B4"
  dark:
    primary: "#AAD0B4"
    on-primary: "#153723"
    primary-container: "#5A7D65"
    on-primary-container: "#FAFFF7"
    secondary: "#BBCABD"
    on-secondary: "#26332A"
    secondary-container: "#3C4A40"
    on-secondary-container: "#E5F5E7"
    tertiary: "#F2B8BD"
    on-tertiary: "#4B252A"
    tertiary-container: "#99686D"
    on-tertiary-container: "#FFFDFF"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121412"
    on-background: "#E2E3DF"
    surface: "#121412"
    surface-dim: "#121412"
    surface-bright: "#383A37"
    surface-container-lowest: "#0D0F0D"
    surface-container-low: "#1A1C1A"
    surface-container: "#1E201E"
    surface-container-high: "#292A28"
    surface-container-highest: "#333533"
    on-surface: "#E2E3DF"
    surface-variant: "#424843"
    on-surface-variant: "#C2C8C1"
    outline: "#8C928B"
    outline-variant: "#424843"
    inverse-surface: "#E2E3DF"
    inverse-on-surface: "#2F312F"
    inverse-primary: "#44664F"
```

## Typography

Sistem tipografi menggunakan pasangan sans-serif modern dengan keterbacaan tinggi: **Red Hat Display** untuk judul dan tajuk utama agar tampil tegas namun ramah, dipadukan dengan **Commissioner** untuk teks isi, label, navigasi, dan data tabel, serta **Source Code Pro** untuk kode referensi atau penanda waktu/angka teknis bila diperlukan.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Display"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Red Hat Display"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Red Hat Display"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Red Hat Display"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Red Hat Display"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Commissioner"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Commissioner"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Commissioner"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Commissioner"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Commissioner"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Commissioner"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Commissioner"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.3px
```

## Layout & Spacing

Tata letak mengikuti **Fixed-Max-Width Grid** (`1200px` di dalam viewport desktop `1366px`) dengan grid 12 kolom dan celah teratur berbasis kelipatan `4px` / `8px`. Pada viewport mobile (`360px`), tata letak beradaptasi menjadi 1 kolom penuh dengan margin halaman `16px` dan jarak antarbagian yang lapang agar mudah dipindai tanpa *horizontal overflow*.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  section-sm: 32px
  page-margin: 24px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers & Low-Contrast Outlines**: permukaan kartu menggunakan `light-surface-container-lowest` (`#FFFFFF`) atau `light-surface-container-low` (`#F4F4F0`) di atas latar krem `light-surface` (`#FAF9F6`), dipisahkan oleh garis tepi tipis `light-outline-variant` (`#C2C8C1`). Hindari bayangan tebal atau efek kaca buram.

## Shapes

Sudut komponen bersifat ramah namun tetap rapi dan formal: tombol dan input menggunakan radius `8px`, kartu konten menggunakan `12px`, panel sorotan atau hero menggunakan `16px`, sedangkan lencana kategori (badge/pill) menggunakan `9999px`.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat dan tenang—hanya menganimasikan warna, opasitas, dan pergeseran ringan pada hover/focus agar antarmuka terasa responsif tanpa animasi dekoratif yang mengganggu pembacaan.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Formal-hangat, informatif, santun, dan ringkas dalam Bahasa Indonesia baku yang mudah dipahami masyarakat umum maupun sivitas akademika.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program, dan tombol utama; *Sentence case* untuk deskripsi, pengumuman, dan petunjuk form.
- **Label Aksi:** Gunakan kata kerja yang jelas (*Lihat Agenda*, *Baca Selengkapnya*, *Simpan Agenda*, *Hapus Agenda*).
- **Placeholder Data:** Selalu gunakan penanda wajar untuk data yang belum terverifikasi (misalnya *"Prof. Dr. [Nama Pimpinan Placeholder]"*, *"Contoh Program Studi"*, *"info@uib-simulasi.ac.id"*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Modal** → `@components/modal.html` — `modal-standard`, `modal-alert`, `modal-drawer`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
