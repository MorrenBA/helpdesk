<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $docTitle }} {{ $periodLabel }}</title>
    <style>
        /*
         * Margin: samping 15mm (sesuai PRD). Atas/bawah lebih luas agar
         * header/footer tetap berada di area margin tanpa menutup konten.
         * Header/footer diposisikan fixed -> lihat rumus dompdf Positioner\Fixed.
         */
        @page { size: A4; margin: 96px 15mm 78px 15mm; }

        * { box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #444441;
            font-size: 11px;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        /* ===== Header & footer berulang di setiap halaman ===== */
        .page-header { position: fixed; top: -90px; left: 0; right: 0; }
        .page-footer { position: fixed; top: 975px; left: 0; right: 0; }

        /* Lebar konten A4 (793.7px @96dpi) - 2 x 15mm (56.7px) = 680px */
        .fixed-width { width: 680px; }

        .sys-brand {
            font-size: 16px; font-weight: 700; color: #3C3489;
            letter-spacing: 3px;
        }
        .sys-sub { font-size: 9.5px; color: #5F5E5A; margin-top: 2px; }

        .header-cell { border-bottom: 2px solid #534AB7; padding-bottom: 8px; vertical-align: middle; }
        .footer-cell { border-top: 1px solid #B4B2A9; padding-top: 6px; font-size: 10px; }
        .footer-brand { font-weight: 700; color: #3C3489; }

        /* ===== Konten ===== */
        .main-title { font-size: 17px; font-weight: 700; color: #3C3489; margin: 0 0 3px; text-align: center; }
        .subtle { color: #5F5E5A; font-size: 10.5px; text-align: center; }

        .section-title {
            font-size: 11px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 2.5px; color: #534AB7; margin: 22px 0 10px;
        }

        /* ===== Tabel rekap ===== */
        table.data { width: 100%; border-collapse: collapse; font-size: 10px; }
        table.data th, table.data td { padding: 5px 7px; text-align: left; vertical-align: top; }
        table.data thead th {
            background: #EEEDFE; color: #3C3489; font-weight: 700; font-size: 9px;
            text-transform: uppercase; letter-spacing: 0.5px;
            border-bottom: 2px solid #534AB7;
        }
        table.data tbody td { border-bottom: 1px solid #D3D1C7; }
        table.data tbody tr:nth-child(even) td { background: #F7F6FD; }
        table.data tr { page-break-inside: avoid; }

        .t-no { width: 30px; text-align: center; color: #534AB7; }
        .t-ticketno { font-weight: 700; white-space: nowrap; }
        .t-date { white-space: nowrap; }
        .t-subj { min-width: 140px; }
        .t-status { width: 78px; }

        .empty {
            border: 1px dashed #D3D1C7; padding: 30px; text-align: center;
            color: #5F5E5A; font-size: 11px;
        }
        .note { margin-top: 14px; font-size: 10.5px; color: #534AB7; font-weight: 700; }

        /* ===== Tanda tangan (halaman terakhir, rata kanan) ===== */
        .signature-wrap { margin-top: 56px; page-break-inside: avoid; width: 100%; }
        .signature-wrap td { vertical-align: top; padding: 0; }
        .signature-block { width: 200px; text-align: center; font-size: 11px; }
        .signature-gap { height: 56px; }
        .signature-name { white-space: nowrap; font-size: 9.5px; padding-top: 4px; }
    </style>
</head>
<body>

    {{-- Header berulang (setiap halaman) --}}
    <table class="page-header fixed-width" style="border-collapse: collapse;" cellspacing="0" cellpadding="0">
        <tr>
            <td class="header-cell" style="width: 100%;">
                <table style="border-collapse: collapse;" cellspacing="0" cellpadding="0">
                    <tr>
                        <td style="padding-right: 10px; vertical-align: middle;">
                            <img src="{{ public_path('images/logo-helpdesk.svg') }}"
                                 alt="Logo Helpdesk" style="width: 40px; height: 40px; display: block;">
                        </td>
                        <td style="vertical-align: middle;">
                            <div class="sys-brand">HELPDESK</div>
                            <div class="sys-sub">Sistem Tiket Inventaris Barang</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Footer berulang (setiap halaman). Nomor halaman digambar oleh
         callback dompdf di PdfService karena CSS counter tidak bisa
         menghitung total halaman ("Halaman 1/0"). --}}
    <table class="page-footer fixed-width" style="border-collapse: collapse;" cellspacing="0" cellpadding="0">
        <tr>
            <td class="footer-cell footer-brand" style="width: 50%;">{{ config('report.warehouse_footer') }}</td>
            <td class="footer-cell" style="width: 50%; text-align: right;">&nbsp;</td>
        </tr>
    </table>

    {{-- ===== Konten ===== --}}
    <h1 class="main-title">{{ $heading }}</h1>
    <div class="subtle">
        Periode: {{ $periodLabel }} &middot; Dicetak {{ now()->format('d/m/Y H:i') }} oleh {{ auth()->user()->name ?? '-' }}
    </div>

    <div class="section-title">Rekap Tiket Masuk</div>

    @if($tickets->isNotEmpty())
        <table class="data">
            <thead>
                <tr>
                    <th class="t-no">NO</th>
                    <th>NO. TIKET</th>
                    <th>TANGGAL</th>
                    <th>PELAPOR</th>
                    <th class="t-subj">SUBJEK</th>
                    <th>KATEGORI</th>
                    <th class="t-status">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $index => $ticket)
                    <tr>
                        <td class="t-no">{{ $index + 1 }}</td>
                        <td><span class="t-ticketno">{{ $ticket->ticket_number }}</span></td>
                        <td class="t-date">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $ticket->user->name ?? '-' }}</td>
                        <td class="t-subj">{{ $ticket->subject }}</td>
                        <td>{{ $ticket->category->name ?? '-' }}</td>
                        <td class="t-status">
                            @php
                                $statusLabels = [
                                    'pending' => 'Pending',
                                    'on_progress' => 'On Progress',
                                    'done' => 'Done',
                                    'rejected' => 'Rejected',
                                ];
                            @endphp
                            {{ $statusLabels[$ticket->status] ?? ucfirst($ticket->status) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="note">Total {{ $tickets->count() }} laporan tiket helpdesk {{ $periodYear }}.</p>
    @else
        <div class="empty">Tidak ada tiket pada periode ini.</div>
    @endif

    {{-- Tanda tangan: hanya halaman terakhir, satu blok utuh --}}
    <div class="signature-wrap">
        <table style="width: 100%; border-collapse: collapse;" cellspacing="0" cellpadding="0">
            <tr>
                <td style="width: 480px;">&nbsp;</td>
                <td class="signature-block">
                    <div>Mengetahui,</div>
                    <div>{{ config('report.signatory_title') }}</div>
                    <div class="signature-gap">&nbsp;</div>
                    <div class="signature-name">( .................................... )</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
