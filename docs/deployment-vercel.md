# Persiapan Deployment Vercel (Docker + FrankenPHP)

Metode ini mengikuti panduan resmi Vercel: *Deploy Laravel on Vercel with Docker*
(`https://vercel.com/kb/guide/laravel-php-with-docker`) dan dokumentasi *Vercel Functions Container Runtime*.

## File Deployment
| File | Fungsi |
|---|---|
| `Dockerfile` | Image FrankenPHP 1 + PHP 8.4 (`intl`, `zip`, `pdo_pgsql`, `pgsql`), build asset Vite/Tailwind + Alpine.js, install dependency Composer produksi, cache event & view |
| `Caddyfile` | Dokumen root `/app/public`, meneruskan route ke `public/index.php`, listen sesuai `$PORT` |
| `.dockerignore` | Mengecualikan `.env`, `vendor/`, `node_modules/`, `public/build/` lokal, log, dan cache lokal dari image |
| `vercel.json` | Mendefinisikan service `app` (Container Runtime) dan rewrite seluruh path ke service tersebut |

> `config:cache` **sengaja tidak dijalankan** saat build karena Vercel menyuntikkan `APP_KEY` dan kredensial database saat runtime.

## Variabel Environment Vercel (nama saja, tanpa nilai)
Wajib diisi di **Vercel → Project → Settings → Environment Variables**:

| Variabel | Keterangan |
|---|---|
| `APP_KEY` | Kunci enkripsi Laravel; buat sekali per environment dengan `php artisan key:generate --show` |
| `APP_URL` | URL deployment Vercel |
| `DB_CONNECTION` | `supabase` |
| `SUPABASE_URL` | Session Pooler URI PostgreSQL Supabase (rahasia; jangan pernah commit/cetak) |
| `SUPABASE_SSLMODE` | `require` |
| `SESSION_SECURE_COOKIE` | `true` (HTTPS) |

Nilai berikut sudah menjadi default di `Dockerfile` dan dapat diubah bila diperlukan:
`APP_ENV=production`, `APP_DEBUG=false`, `LOG_CHANNEL=stderr`,
`APP_MAINTENANCE_DRIVER=cache`, `CACHE_STORE=database`, `SESSION_DRIVER=database`,
`QUEUE_CONNECTION=database`, `DB_CONNECTION=supabase`.

Tabel `sessions`, `cache`, `cache_locks`, dan `jobs` sudah tersedia di Supabase.

## Langkah Berikutnya (belum dijalankan)
1. Pastikan `Dockerfile`, `Caddyfile`, `.dockerignore`, `vercel.json` sudah masuk Git jika deploy lewat Git.
2. Impor repositori ke Vercel; pilih preset **Container** (atau `Dockerfile.vercel` bila terdeteksi framework lain).
3. Isi semua env var di atas di Vercel (Production/Preview), **tanpa** menyalin `.env` lokal.
4. Jalankan migrasi sebagai langkah release/CI terpisah, **bukan** saat container startup:
   `DB_CONNECTION=supabase php artisan migrate --force`
5. Buat akun admin online secara interaktif (tanpa kredensial di repositori):
   `DB_CONNECTION=supabase php artisan portal:create-admin`
6. Deploy: `vercel deploy` (Preview) atau `vercel deploy --prod` (Production) setelah pemeriksaan.
7. Uji `/up`, halaman publik, `/admin/login`, serta verifikasi 5 agenda (`4 published + 1 draft`) tampil sesuai hak akses.

## Catatan
- Deployment **belum** dijalankan; file di atas hanya persiapan.
- Konfigurasi MySQL lokal (`.env`, `config/database.php` koneksi `mysql`) tidak diubah.
- Container filesystem tidak persisten: jangan menyimpan upload/session/cache ke file lokal; gunakan Supabase untuk state dan log lewat `stderr`.
