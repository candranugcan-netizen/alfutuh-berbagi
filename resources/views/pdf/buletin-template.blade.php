<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $buletin['judul'] }}</title>
    <style>
        @page {
            margin: 18mm 16mm 18mm 16mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5pt;
            line-height: 1.68;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .masthead {
            background-color: {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? '#2B5B84' : '#155E4B' }};
            color: #ffffff;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .masthead-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-label {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #d1fae5;
            margin: 0 0 3px 0;
        }
        .brand-name {
            font-family: DejaVu Serif, serif;
            font-size: 18pt;
            font-weight: bold;
            margin: 0;
            letter-spacing: 0.4px;
            color: #ffffff;
        }
        .edition-box {
            text-align: right;
            vertical-align: middle;
        }
        .edition-badge {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 4px 10px;
            border-radius: 99px;
            margin-bottom: 5px;
        }
        .edition-date {
            font-size: 8.5pt;
            color: #e2e8f0;
            margin: 0;
        }
        .double-rule {
            border-top: 2px solid {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? '#2B5B84' : '#155E4B' }};
            border-bottom: 1px solid #cbd5e1;
            height: 4px;
            margin-bottom: 18px;
        }
        .meta-row {
            margin-bottom: 8px;
            font-size: 8.5pt;
            color: #475569;
        }
        .meta-cat {
            display: inline-block;
            background-color: #f0f6fa;
            color: #2B5B84;
            border: 1px solid #d6e6f2;
            padding: 2px 9px;
            border-radius: 99px;
            font-weight: bold;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-right: 8px;
        }
        .title {
            font-family: DejaVu Serif, serif;
            font-size: 21pt;
            line-height: 1.25;
            font-weight: bold;
            color: #0f172a;
            margin: 8px 0 8px 0;
        }
        .byline {
            font-size: 9pt;
            color: #475569;
            margin: 0 0 16px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .byline strong {
            color: {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? '#2B5B84' : '#155E4B' }};
        }
        .summary-box {
            background-color: #f2f7f4;
            border-left: 4px solid {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? '#2B5B84' : '#155E4B' }};
            padding: 11px 14px;
            margin: 0 0 18px 0;
            font-size: 9.8pt;
            color: #334155;
            font-style: italic;
            border-radius: 0 6px 6px 0;
        }
        .content p {
            margin: 0 0 11px 0;
            text-align: justify;
        }
        .content h2 {
            font-family: DejaVu Serif, serif;
            font-size: 13pt;
            font-weight: bold;
            color: {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? '#2B5B84' : '#155E4B' }};
            margin: 18px 0 8px 0;
            padding-bottom: 3px;
            border-bottom: 1px solid #e2e8f0;
        }
        .content blockquote {
            background-color: #f8fafc;
            border-left: 3px solid #d97706;
            margin: 12px 0 14px 0;
            padding: 10px 14px;
            font-family: DejaVu Serif, serif;
            font-style: italic;
            color: #334155;
            font-size: 10pt;
        }
        .bullet-item {
            margin: 0 0 6px 14px;
            padding-left: 6px;
            text-align: justify;
        }
        .bullet-dot {
            color: {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? '#2B5B84' : '#155E4B' }};
            font-weight: bold;
            margin-right: 6px;
        }
        .closing-box {
            margin-top: 22px;
            padding: 11px 14px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 8.5pt;
            color: #475569;
            text-align: center;
        }
        .closing-box strong {
            color: #0f172a;
        }
        .footer {
            position: fixed;
            bottom: -11mm;
            left: 0;
            right: 0;
            border-top: 1px solid #cbd5e1;
            padding-top: 5px;
            font-size: 8pt;
            color: #64748b;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>Al Futuh Berbagi · Buletin Dakwah {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? 'Bulanan' : 'Pekanan' }}</td>
                <td style="text-align: right;">{{ $buletin['edisi'] ?? '' }}</td>
            </tr>
        </table>
    </div>

    <div class="masthead">
        <table class="masthead-table">
            <tr>
                <td style="vertical-align: middle;">
                    <p class="brand-label">Yayasan Al Futuh Berbagi</p>
                    <p class="brand-name">Buletin Al Futuh</p>
                </td>
                <td class="edition-box">
                    <div class="edition-badge">
                        Buletin {{ ($buletin['periode'] ?? 'pekanan') === 'bulanan' ? 'Bulanan' : 'Pekanan' }}
                        @if(!empty($buletin['edisi'])) · {{ $buletin['edisi'] }} @endif
                    </div>
                    <p class="edition-date">{{ $tanggalFormatted }}@if(!empty($tanggalHijriah))<br>{{ $tanggalHijriah }}@endif</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="double-rule"></div>

    <div class="meta-row">
        @if(!empty($buletin['kategori']))
            <span class="meta-cat">{{ $buletin['kategori'] }}</span>
        @endif
        @if(!empty($buletin['edisi']))
            <span>Edisi: <strong>{{ $buletin['edisi'] }}</strong></span>
        @endif
    </div>

    <h1 class="title">{{ $buletin['judul'] }}</h1>

    <p class="byline">
        Ditulis oleh <strong>{{ !empty($buletin['penulis']) ? $buletin['penulis'] : 'Tim Redaksi Al Futuh' }}</strong>
        &nbsp;·&nbsp; Diterbitkan {{ $tanggalFormatted }}@if(!empty($tanggalHijriah)) / {{ $tanggalHijriah }}@endif
    </p>

    @if(!empty($buletin['ringkasan']))
        <div class="summary-box">
            {{ $buletin['ringkasan'] }}
        </div>
    @endif

    <div class="content">
        @foreach($blocks as $block)
            @if($block['type'] === 'heading')
                <h2>{{ $block['text'] }}</h2>
            @elseif($block['type'] === 'quote')
                <blockquote>{!! nl2br(e($block['text'])) !!}</blockquote>
            @elseif($block['type'] === 'bullet')
                <div class="bullet-item"><span class="bullet-dot">&bull;</span>{{ $block['text'] }}</div>
            @else
                <p>{!! nl2br(e($block['text'])) !!}</p>
            @endif
        @endforeach
    </div>

    <div class="closing-box">
        <strong>Wallahu a'lam bish-shawab.</strong><br>
        Buletin ini diterbitkan oleh Yayasan Al Futuh Berbagi untuk dakwah dan edukasi umat. Silakan sebarkan dengan tetap menjaga adab dan amanah ilmiah.
    </div>
</body>
</html>
