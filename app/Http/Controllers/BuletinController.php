<?php

namespace App\Http\Controllers;

use App\Models\Buletin;
use App\Support\HijriDate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BuletinController extends Controller
{
    /**
     * Halaman Rak Biblio Buletin Al Futuh (Pekanan & Bulanan).
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $periode = trim((string) $request->query('periode', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = $request->query('urut') === 'populer' ? 'populer' : 'terbaru';

        if (!Schema::hasTable('buletins')) {
            return view('islami.buletin.index', [
                'buletins' => new LengthAwarePaginator([], 0, 12, 1, ['path' => $request->url()]),
                'featuredBuletin' => null,
                'categories' => collect(),
                'search' => $search,
                'periode' => $periode,
                'kategori' => $kategori,
                'sort' => $sort,
                'counts' => ['all' => 0, 'pekanan' => 0, 'bulanan' => 0],
            ]);
        }

        $counts = [
            'all' => Buletin::published()->count(),
            'pekanan' => Buletin::published()->where('periode', Buletin::PERIODE_PEKANAN)->count(),
            'bulanan' => Buletin::published()->where('periode', Buletin::PERIODE_BULANAN)->count(),
        ];

        $categories = Buletin::published()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $featuredBuletin = ($search === '' && $periode === '' && $kategori === '')
            ? Buletin::published()->orderByDesc('tanggal_terbit')->orderByDesc('id')->first()
            : null;

        $query = Buletin::published();

        if (in_array($periode, [Buletin::PERIODE_PEKANAN, Buletin::PERIODE_BULANAN], true)) {
            $query->where('periode', $periode);
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        if ($search !== '') {
            $query->search($search);
        }

        if ($sort === 'populer') {
            $query->orderByDesc('downloads_count')->orderByDesc('views_count')->orderByDesc('tanggal_terbit');
        } else {
            $query->orderByDesc('tanggal_terbit')->orderByDesc('id');
        }

        $buletins = $query->paginate(12)->withQueryString();

        return view('islami.buletin.index', compact(
            'buletins',
            'featuredBuletin',
            'categories',
            'search',
            'periode',
            'kategori',
            'sort',
            'counts'
        ));
    }

    /**
     * Halaman Baca Nyaman Buletin (Mode Baca Artikel + Pratinjau PDF).
     */
    public function show(Request $request, string $slug)
    {
        abort_unless(Schema::hasTable('buletins'), 404);

        $buletin = Buletin::published()->where('slug', $slug)->firstOrFail();

        $sessionKey = 'buletin_viewed_' . $buletin->id;
        if (!$request->session()->has($sessionKey)) {
            $buletin->increment('views_count');
            $request->session()->put($sessionKey, true);
        }

        $contentBlocks = Buletin::parseContentBlocks($buletin->konten);

        $relatedBuletins = Buletin::published()
            ->where('id', '!=', $buletin->id)
            ->orderByRaw('CASE WHEN periode = ? THEN 0 ELSE 1 END', [$buletin->periode])
            ->orderByDesc('tanggal_terbit')
            ->take(4)
            ->get();

        return view('islami.buletin.show', compact('buletin', 'contentBlocks', 'relatedBuletins'));
    }

    /**
     * Download langsung file PDF buletin tanpa membuka tab baru.
     */
    public function download(string $slug)
    {
        abort_unless(Schema::hasTable('buletins'), 404);

        $buletin = Buletin::published()->where('slug', $slug)->firstOrFail();
        $buletin->increment('downloads_count');

        if ($buletin->file_pdf && Storage::disk('public')->exists($buletin->file_pdf)) {
            return Storage::disk('public')->download(
                $buletin->file_pdf,
                $buletin->download_filename,
                ['Content-Type' => 'application/pdf']
            );
        }

        if (!empty($buletin->konten)) {
            $carbon = ($buletin->tanggal_terbit ?? now())->copy()->locale('id');
            $pdf = Pdf::loadView('pdf.buletin-template', [
                'buletin' => $buletin->toArray(),
                'blocks' => Buletin::parseContentBlocks($buletin->konten),
                'tanggalFormatted' => $carbon->translatedFormat('d F Y'),
                'tanggalHijriah' => HijriDate::formatFull($carbon),
            ])->setPaper('a4', 'portrait');

            return $pdf->download($buletin->download_filename);
        }

        return back()->with('error', 'File PDF buletin belum tersedia.');
    }
}
