<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $buletin['judul'] }}</title>
    <style>
        @page {
            margin: 7mm 12mm 15mm 12mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.3pt;
            line-height: 1.5;
            color: #111827;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        /* Kop Gambar Custom (Buletin Dakwah Al Futuh) */
        .kop-wrap {
            width: 100%;
            margin: 0 0 0 0;
            padding: 0;
            overflow: hidden;
        }
        .kop-img {
            width: 100%;
            height: auto;
            display: block;
            margin-bottom: -36px;
        }
        .kop-meta-bar {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1px solid #cbd5e1;
            margin: 0 0 9px 0;
            font-size: 7.7pt;
            color: #334155;
        }
        .kop-meta-bar td {
            padding: 3px 0 4px 0;
            vertical-align: middle;
        }
        .kop-meta-edition {
            font-weight: bold;
            color: #0b3b1e;
            text-align: left;
        }
        .kop-meta-date {
            font-weight: bold;
            color: #334155;
            text-align: right;
        }

        /* Masthead ala Buletin Dakwah (Fallback) */
        .masthead {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .masthead td {
            vertical-align: bottom;
            padding: 0;
        }
        .logo-cell {
            width: 60px;
            padding-right: 8px;
            vertical-align: middle !important;
        }
        .logo-img {
            width: 54px;
            height: 54px;
            display: block;
        }
        .brand-kicker {
            font-size: 9.5pt;
            font-weight: bold;
            color: #111827;
            margin: 0 0 1px 0;
            letter-spacing: 0.2px;
        }
        .brand-kicker-accent {
            color: #1B5E20;
        }
        .brand-wordmark {
            font-family: DejaVu Sans, sans-serif;
            font-size: 30pt;
            font-weight: bold;
            line-height: 0.92;
            letter-spacing: -1.5px;
            color: #0f172a;
            margin: 0;
        }
        .meta-cell {
            text-align: right;
            width: 195px;
            padding-bottom: 3px;
            vertical-align: bottom !important;
        }
        .top-tagline {
            font-size: 7.5pt;
            font-weight: bold;
            color: #D96B16;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin: 0 0 6px 0;
        }
        .edition-title {
            font-size: 8.8pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 1px 0;
        }
        .edition-dates {
            font-size: 7.8pt;
            color: #334155;
            line-height: 1.32;
            margin: 0;
        }

        /* Garis hitam tebal masthead */
        .masthead-rule {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .rule-dark {
            border-top: 2.2px solid #0f172a;
            height: 1px;
        }
        .rule-orange {
            border-top: 2.2px solid #D96B16;
            width: 72px;
            height: 1px;
        }

        /* Bismillah / Ornamen Tengah */
        .bismillah-wrap {
            text-align: center;
            margin: 2px 0 6px 0;
        }
        .bismillah-text {
            font-family: DejaVu Serif, serif;
            font-style: italic;
            font-size: 10.5pt;
            color: #D96B16;
            letter-spacing: 0.6px;
            margin: 0;
        }

        /* Judul Besar Kapital Tengah */
        .headline {
            font-family: DejaVu Sans, sans-serif;
            font-size: 15.5pt;
            font-weight: bold;
            line-height: 1.24;
            text-transform: uppercase;
            text-align: center;
            color: #0f172a;
            margin: 0 18px 6px 18px;
            letter-spacing: 0.2px;
        }
        .byline {
            text-align: center;
            font-size: 7.6pt;
            color: #475569;
            margin: 0 0 11px 0;
        }
        .byline strong {
            color: #1B5E20;
        }

        .summary-strip {
            background-color: #f8fafc;
            border-left: 3px solid #D96B16;
            padding: 6px 10px;
            margin: 0 0 11px 0;
            font-family: DejaVu Serif, serif;
            font-style: italic;
            font-size: 8.1pt;
            color: #334155;
            line-height: 1.45;
        }

        /* Layout 3 Kolom Buletin (Table-based agar 100% stabil di DomPDF) */
        .cols-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .col-cell {
            width: 33.33%;
            vertical-align: top;
            padding: 0 7px;
        }
        .col-first {
            padding-left: 0;
        }
        .col-last {
            padding-right: 0;
        }

        /* Drop Cap Kotak Hitam */
        .dropcap-box {
            float: left;
            background-color: #0f172a;
            color: #ffffff;
            font-family: DejaVu Sans, sans-serif;
            font-size: 20pt;
            font-weight: bold;
            line-height: 1;
            padding: 4px 8px 5px 8px;
            margin: 1px 6px 2px 0;
        }

        .col-p {
            margin: 0 0 7.5px 0;
            text-align: justify;
            word-wrap: break-word;
        }
        .col-h {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.6pt;
            font-weight: bold;
            color: #0f172a;
            margin: 9px 0 3px 0;
            text-align: left;
            line-height: 1.28;
        }
        .col-quote {
            background-color: #f8fafc;
            border-left: 2.5px solid #D96B16;
            padding: 5px 7px;
            margin: 6px 0 8px 0;
            font-family: DejaVu Serif, serif;
            font-style: italic;
            font-size: 7.9pt;
            color: #334155;
            line-height: 1.42;
            text-align: left;
        }
        .col-bullet {
            margin: 0 0 4px 0;
            padding-left: 9px;
            text-align: justify;
            position: relative;
        }
        .col-bullet-dot {
            color: #1B5E20;
            font-weight: bold;
            margin-left: -9px;
            margin-right: 4px;
        }

        /* Kotak Info & Ajakan Donasi di Bagian Paling Akhir Halaman Terakhir */
        .info-card {
            margin-top: 14px;
            background-color: #f4f6f4;
            border: 1px solid #d5e0d8;
            border-top: 3px solid #1B5E20;
            padding: 9px 12px;
            color: #0f172a;
            page-break-inside: avoid;
        }
        .info-card-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-card-title {
            font-size: 8.6pt;
            font-weight: bold;
            margin: 0 0 2px 0;
            color: #1B5E20;
        }
        .info-card-text {
            font-size: 7.4pt;
            line-height: 1.4;
            color: #334155;
            margin: 0;
        }
        .info-card-cta {
            font-size: 7.7pt;
            line-height: 1.45;
            color: #1e293b;
            margin: 0;
        }
        .info-card-badge {
            font-size: 8.4pt;
            font-weight: bold;
            color: #D96B16;
            margin: 3px 0 0 0;
        }

        /* Footer Pita Oranye di Bawah Setiap Halaman */
        .footer-bar {
            position: fixed;
            bottom: -10.5mm;
            left: 0;
            right: 0;
            background-color: #D96B16;
            color: #ffffff;
            text-align: center;
            padding: 4.5px 10px;
            font-size: 7.6pt;
            font-weight: bold;
            letter-spacing: 0.2px;
        }
        .footer-sub {
            font-weight: normal;
            font-size: 6.9pt;
            color: #ffedd5;
        }

        .page-break {
            page-break-before: always;
        }
        .cont-header {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 4px;
            margin-bottom: 10px;
            font-size: 7.6pt;
            color: #475569;
        }
        .cont-header td {
            padding-bottom: 4px;
        }
    </style>
</head>
<body>
    @php
        // Embed Kop Custom Buletin Dakwah Al Futuh jika sudah disimpan di public/images/kop-buletin.png
        $kopPngPath = public_path('images/kop-buletin.png');
        $kopDataUri = file_exists($kopPngPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($kopPngPath))
            : null;

        // Embed Logo Al Futuh Berbagi sebagai base64 fallback
        $logoPngPath = public_path('images/icon-192.png');
        $logoDataUri = file_exists($logoPngPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPngPath))
            : null;

        $periodeLabel = ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? 'Bulanan' : 'Pekanan';

        // Ekstrak nomor edisi singkat (misal "Edisi 01") untuk header kanan ala referensi
        $rawEdisi = trim((string) ($buletin['edisi'] ?? ''));
        $shortEdisi = 'Edisi 01';
        if (preg_match('/Edisi\s*#?\s*(\d+)/i', $rawEdisi, $em)) {
            $shortEdisi = 'Edisi ' . str_pad($em[1], 2, '0', STR_PAD_LEFT);
        } elseif ($rawEdisi !== '') {
            $shortEdisi = $rawEdisi;
        }

        // Pecah blok konten menjadi potongan yang mudah diseimbangkan ke 3 kolom
        $preparedBlocks = [];
        foreach ($blocks as $block) {
            $preparedBlocks[] = [
                'type' => $block['type'],
                'text' => $block['text'],
                'weight' => max(8, strlen($block['text'])) + ($block['type'] === 'heading' ? 40 : 18),
            ];
        }

        // Pisahkan halaman pertama (target ±2600 karakter total) dan halaman lanjutan bila teks panjang
        $firstPageBlocks = [];
        $restBlocks = [];
        $accWeight = 0;
        $firstPageBudget = 2500;

        foreach ($preparedBlocks as $idx => $b) {
            if ($idx === 0 || ($accWeight + $b['weight'] <= $firstPageBudget && empty($restBlocks))) {
                $firstPageBlocks[] = $b;
                $accWeight += $b['weight'];
            } else {
                $restBlocks[] = $b;
            }
        }

        // Helper seimbangkan array blok ke 3 kolom
        $distributeToThreeCols = function (array $items): array {
            $cols = [[], [], []];
            if (empty($items)) {
                return $cols;
            }
            $totalWeight = array_sum(array_column($items, 'weight'));
            $targetPerCol = max(1, $totalWeight / 3);
            $colIdx = 0;
            $running = 0;

            foreach ($items as $item) {
                $cols[$colIdx][] = $item;
                $running += $item['weight'];
                if ($colIdx < 2 && $running >= $targetPerCol) {
                    $colIdx++;
                    $running = 0;
                }
            }

            return $cols;
        };

        $pageOneCols = $distributeToThreeCols($firstPageBlocks);
        $restPages = [];
        if (!empty($restBlocks)) {
            $chunk = [];
            $chunkW = 0;
            foreach ($restBlocks as $rb) {
                if (!empty($chunk) && $chunkW + $rb['weight'] > 3200) {
                    $restPages[] = $distributeToThreeCols($chunk);
                    $chunk = [];
                    $chunkW = 0;
                }
                $chunk[] = $rb;
                $chunkW += $rb['weight'];
            }
            if (!empty($chunk)) {
                $restPages[] = $distributeToThreeCols($chunk);
            }
        }

        $dropCapUsed = false;
    @endphp

    <!-- Footer Pita Oranye Bawah -->
    <div class="footer-bar">
        @if($periodeLabel === 'Pekanan')
            Tidak dibaca saat khatib sedang khutbah
        @else
            Buletin Bulanan · Al Futuh Berbagi
        @endif
        <span class="footer-sub"> &nbsp;·&nbsp; {{ $shortEdisi }} &nbsp;·&nbsp; Al Futuh Berbagi</span>
    </div>

    <!-- MASTHEAD / KOP BULETIN -->
    @if($kopDataUri)
        <div class="kop-wrap">
            <img src="{{ $kopDataUri }}" alt="Kop Buletin Dakwah Al Futuh" class="kop-img">
        </div>
        <table class="kop-meta-bar">
            <tr>
                <td class="kop-meta-edition">{{ $shortEdisi }} ({{ $periodeLabel }})</td>
                <td class="kop-meta-date">
                    @if(!empty($tanggalHijriah)){{ $tanggalHijriah }} / @endif{{ $tanggalFormatted }} M
                </td>
            </tr>
        </table>
    @else
        <table class="masthead">
            <tr>
                @if($logoDataUri)
                    <td class="logo-cell">
                        <img src="{{ $logoDataUri }}" alt="Logo Al Futuh Berbagi" class="logo-img">
                    </td>
                @endif
                <td>
                    <p class="brand-kicker">Buletin Dakwah <span class="brand-kicker-accent">{{ $periodeLabel }}</span></p>
                    <p class="brand-wordmark">al futuh</p>
                </td>
                <td class="meta-cell">
                    <p class="top-tagline">Al Futuh Berbagi</p>
                    <p class="edition-title">{{ $shortEdisi }}</p>
                    <p class="edition-dates">
                        @if(!empty($tanggalHijriah)){{ $tanggalHijriah }} /<br>@endif
                        {{ $tanggalFormatted }} M
                    </p>
                </td>
            </tr>
        </table>

        <!-- GARIS PEMISAH MASTHEAD -->
        <table class="masthead-rule">
            <tr>
                <td class="rule-orange"></td>
                <td class="rule-dark"></td>
            </tr>
        </table>
    @endif

    <!-- BISMILLAH ORNAMEN -->
    <div class="bismillah-wrap">
        <p class="bismillah-text">Bismillahirrahmanirrahim</p>
    </div>

    <!-- JUDUL UTAMA KAPITAL -->
    <h1 class="headline">{{ $buletin['judul'] }}</h1>

    <p class="byline">
        Oleh <strong>{{ !empty($buletin['penulis']) ? $buletin['penulis'] : 'Tim Redaksi Al Futuh' }}</strong>
        @if(!empty($buletin['kategori'])) &nbsp;·&nbsp; {{ $buletin['kategori'] }} @endif
    </p>

    @if(!empty($buletin['ringkasan']))
        <div class="summary-strip">
            {{ $buletin['ringkasan'] }}
        </div>
    @endif

    <!-- ISI HALAMAN 1 (3 KOLOM) -->
    <table class="cols-table">
        <tr>
            @foreach($pageOneCols as $cIdx => $colItems)
                <td class="col-cell {{ $cIdx === 0 ? 'col-first' : ($cIdx === 2 ? 'col-last' : '') }}">
                    @foreach($colItems as $b)
                        @if($b['type'] === 'heading')
                            <p class="col-h">{{ $b['text'] }}</p>
                        @elseif($b['type'] === 'quote')
                            <div class="col-quote">{!! nl2br(e($b['text'])) !!}</div>
                        @elseif($b['type'] === 'bullet')
                            <p class="col-bullet"><span class="col-bullet-dot">&bull;</span>{{ $b['text'] }}</p>
                        @else
                            @if(!$dropCapUsed && $cIdx === 0 && strlen($b['text']) > 1)
                                @php
                                    $firstChar = mb_strtoupper(mb_substr($b['text'], 0, 1));
                                    $restText = mb_substr($b['text'], 1);
                                    $dropCapUsed = true;
                                @endphp
                                <p class="col-p"><span class="dropcap-box">{{ $firstChar }}</span>{!! nl2br(e($restText)) !!}</p>
                            @else
                                <p class="col-p">{!! nl2br(e($b['text'])) !!}</p>
                            @endif
                        @endif
                    @endforeach
                </td>
            @endforeach
        </tr>
    </table>

    <!-- HALAMAN LANJUTAN (BILA TEKS PANJANG) -->
    @foreach($restPages as $pCols)
        <div class="page-break"></div>
        <table class="cont-header">
            <tr>
                <td><strong>BULETIN AL FUTUH</strong> &nbsp;·&nbsp; {{ $buletin['judul'] }}</td>
                <td style="text-align: right;">{{ $shortEdisi }} · {{ $tanggalFormatted }}</td>
            </tr>
        </table>

        <table class="cols-table">
            <tr>
                @foreach($pCols as $cIdx => $colItems)
                    <td class="col-cell {{ $cIdx === 0 ? 'col-first' : ($cIdx === 2 ? 'col-last' : '') }}">
                        @foreach($colItems as $b)
                            @if($b['type'] === 'heading')
                                <p class="col-h">{{ $b['text'] }}</p>
                            @elseif($b['type'] === 'quote')
                                <div class="col-quote">{!! nl2br(e($b['text'])) !!}</div>
                            @elseif($b['type'] === 'bullet')
                                <p class="col-bullet"><span class="col-bullet-dot">&bull;</span>{{ $b['text'] }}</p>
                            @else
                                <p class="col-p">{!! nl2br(e($b['text'])) !!}</p>
                            @endif
                        @endforeach
                    </td>
                @endforeach
            </tr>
        </table>
    @endforeach

    <!-- KOTAK INFO EDISI & AJAKAN BERDONASI (SELALU DI AKHIR HALAMAN TERAKHIR) -->
    <div class="info-card">
        <table class="info-card-table">
            <tr>
                <td style="width: 38%; vertical-align: middle; padding-right: 12px; border-right: 1px solid #cbd5e1;">
                    <p class="info-card-title">Buletin Al Futuh</p>
                    <p class="info-card-text">
                        {{ $shortEdisi }} ({{ $periodeLabel }})<br>
                        @if(!empty($tanggalHijriah)){{ $tanggalHijriah }}<br>@endif
                        {{ $tanggalFormatted }}
                    </p>
                    <p class="info-card-badge">Al Futuh Berbagi</p>
                </td>
                <td style="width: 62%; vertical-align: middle; padding-left: 12px;">
                    <p class="info-card-title" style="color: #D96B16;">Mari Dukung Dakwah &amp; Berbagi Kebaikan</p>
                    <p class="info-card-cta">
                        Jadilah bagian dari keberlanjutan dakwah, pendidikan Al-Qur'an, dan program sosial umat bersama <strong>Al Futuh Berbagi</strong>. Salurkan infaq &amp; sedekah terbaik Anda melalui:
                        <br><strong>{{ preg_replace('#^https?://#', '', url('/')) }}</strong>
                    </p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
