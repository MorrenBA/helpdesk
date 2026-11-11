# AGENTS.md — Helpdesk (Laravel + Tailwind + Alpine)

## Konvensi Layout & Anti "Space Kosong"

1. **Halaman DATA** (`dashboard`, index, list, tabel) → kontainer **full-width**, jangan `max-w-* mx-auto`.
   Pakai: `<div class="px-4 sm:px-6 lg:px-8">`.
2. **Halaman FORM / DETAIL percakapan** → boleh dibatasi lebar (`max-w-2xl`, `max-w-3xl`, `max-w-5xl`)
   demi keterbacaan. Detail tiket (show) tetap centered; jangan di-full-width.
3. **`min-h-screen`** boleh untuk menjamin background penuh, tapi pastikan konten benar-benar mengisi;
   kalau konten pendek, tambahkan panel/konten (lihat poin 4), jangan biarkan ruang kosong menggantung.
4. **Dashboard harus "padat"**: minimal 2-3 baris konten (stat cards + tabel/list + panel sekunder seperti
   progress bar / breakdown). Reuse `x-stat-card` (ada prop `big`) dan `glass-card`.
5. **Empty state** harus actionable: ikon/ilustrasi + pesan + tombol aksi, bukan teks kecil di tengah ruang.
6. **Sidebar HANYA untuk role admin** (`layouts/sidebar.blade.php` dirender kondisional di `layouts/app.blade.php`
   lewat `$isAdmin`). User & technician memakai horizontal top navbar (brand kiri, breadcrumb tengah, dropdown kanan).
7. Semua tombol/aksi intensif memakai utilitas `glass-card`, `btn-glow`, `text-gradient`, `animate-pulse-ring`
   yang sudah ada di `resources/css/app.css` — jangan bikin class baru kalau sudah ada.
8. Penyusunan panel memakai grid responsif (`sm:`/`lg:`/`xl:`), bukan hard-code satu kolom lebar.

> Sumber keputusan: revisian dosen — tantangan utama webapp adalah **terlalu banyak space kosong**.