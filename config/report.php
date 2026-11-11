<?php

/*
|--------------------------------------------------------------------------
| Pengaturan Laporan Tiket (PDF)
|--------------------------------------------------------------------------
| Dua label di bawah berasal dari revisi pembimbing. Simpan sebagai
| konfigurasi agar mudah diganti tanpa menyentuh template PDF.
*/

return [

    // Teks footer kiri pada setiap halaman laporan.
    'warehouse_footer' => env('REPORT_WAREHOUSE_FOOTER', 'Bagian Gudang'),

    // Jabatan pada blok tanda tangan (halaman terakhir).
    'signatory_title' => env('REPORT_SIGNATORY_TITLE', 'Penanggung Jawab Gudang'),

];
