<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class PdfService
{
    public const MONTHS = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    /**
     * Margin samping @page dalam pt (15mm). Harus sinkron dengan
     *
     * @page di resources/views/pdf/report.blade.php.
     */
    private const SIDE_MARGIN_PT = 42.52;

    /**
     * Jarak (pt) garis dasar (baseline) footer dari tepi bawah halaman.
     * Dikalibrasi agar teks "Halaman X/Y" sebaris dengan "Gudang"
     * di footer CSS (.page-footer pada report.blade.php).
     */
    private const FOOTER_BASELINE_PT = 21.3;

    /**
     * Warna teks nomor halaman (RGB skala 0..1, setara #444441).
     *
     * dompdf menulis nilai ini apa adanya ke operator PDF "rg" yang
     * hanya menerima rentang 0..1; nilai 0..255 akan di-clamp viewer
     * menjadi putih sehingga teksnya tak terlihat.
     */
    private const FOOTER_TEXT_COLOR = [0x44 / 255, 0x44 / 255, 0x41 / 255];

    /**
     * @param  Collection  $tickets  Tiket terurut tanggal terbaru.
     * @param  string  $periodLabel  Label periode, mis. "September 2026".
     */
    public static function render($tickets, string $periodLabel)
    {
        preg_match('/\d{4}/', $periodLabel, $matches);
        $periodYear = $matches[0] ?? '';

        $pdf = Pdf::loadView('pdf.report', [
            'tickets' => $tickets,
            'docTitle' => 'Laporan',
            'heading' => 'Laporan Tiket Helpdesk',
            'periodLabel' => $periodLabel,
            'periodYear' => $periodYear,
        ])->setPaper('a4', 'portrait');

        /*
         * "Halaman X/Y" digambar lewat callback end_document karena CSS
         * counter(pages) selalu 0 pada fixed footer dompdf ("dari 0").
         * Callback dipanggil per halaman SETELAH seluruh halaman jadi,
         * sehingga total halaman (Y) dijamin benar.
         */
        $pdf->setCallbacks([
            [
                'event' => 'end_document',
                'f' => function (int $pageNumber, int $pageCount, $canvas, $fontMetrics): void {
                    $text = 'Halaman '.$pageNumber.'/'.$pageCount;
                    $font = $fontMetrics->getFont('DejaVu Sans');
                    $size = 9;

                    $width = $fontMetrics->getTextWidth($text, $font, $size);
                    $x = $canvas->get_width() - self::SIDE_MARGIN_PT - $width;
                    $y = $canvas->get_height()
                        - $fontMetrics->getFontHeight($font, $size)
                        - self::FOOTER_BASELINE_PT;

                    $canvas->text($x, $y, $text, $font, $size, self::FOOTER_TEXT_COLOR);
                },
            ],
        ]);

        return $pdf;
    }

    /**
     * @param  Collection  $tickets  Tiket terurut tanggal terbaru.
     * @param  string  $periodLabel  Label periode, mis. "September 2026".
     * @param  string  $fileName  Nama file tanpa ekstensi ".pdf".
     */
    public static function report($tickets, string $periodLabel, string $fileName)
    {
        return self::render($tickets, $periodLabel)->download($fileName.'.pdf');
    }

    public static function monthName(int $month): string
    {
        return self::MONTHS[$month - 1];
    }
}
