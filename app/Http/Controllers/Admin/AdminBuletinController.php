<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buletin;
use App\Services\ImageOptimizer;
use App\Support\HijriDate;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminBuletinController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = in_array($request->query('tab'), ['upload', 'template'], true)
            ? $request->query('tab')
            : 'daftar';
        $periode = trim((string) $request->query('periode', ''));
        $search = trim((string) $request->query('q', ''));

        if (!Schema::hasTable('buletins')) {
            $today = now()->toDateString();
            return view('admin.buletin.index', [
                'tableReady' => false,
                'activeTab' => $activeTab,
                'periode' => $periode,
                'search' => $search,
                'buletins' => collect(),
                'stats' => ['all' => 0, 'pekanan' => 0, 'bulanan' => 0, 'downloads' => 0],
                'nextSequences' => ['pekanan' => 1, 'bulanan' => 1],
                'defaultEdisi' => [
                    'pekanan' => HijriDate::formatEdition(1, $today),
                    'bulanan' => HijriDate::formatEdition(1, $today),
                ],
                'defaultTanggal' => $today,
            ]);
        }

        $stats = [
            'all' => Buletin::count(),
            'pekanan' => Buletin::where('periode', Buletin::PERIODE_PEKANAN)->count(),
            'bulanan' => Buletin::where('periode', Buletin::PERIODE_BULANAN)->count(),
            'downloads' => (int) Buletin::sum('downloads_count'),
        ];

        $nextSequences = [
            'pekanan' => $this->getNextSequence(Buletin::PERIODE_PEKANAN),
            'bulanan' => $this->getNextSequence(Buletin::PERIODE_BULANAN),
        ];

        $today = now()->toDateString();
        $defaultEdisi = [
            'pekanan' => HijriDate::formatEdition($nextSequences['pekanan'], $today),
            'bulanan' => HijriDate::formatEdition($nextSequences['bulanan'], $today),
        ];

        $query = Buletin::query()->orderByDesc('tanggal_terbit')->orderByDesc('id');

        if (in_array($periode, [Buletin::PERIODE_PEKANAN, Buletin::PERIODE_BULANAN], true)) {
            $query->where('periode', $periode);
        }

        if ($search !== '') {
            $query->search($search);
        }

        $buletins = $query->paginate(12)->withQueryString();

        return view('admin.buletin.index', [
            'tableReady' => true,
            'activeTab' => $activeTab,
            'periode' => $periode,
            'search' => $search,
            'buletins' => $buletins,
            'stats' => $stats,
            'nextSequences' => $nextSequences,
            'defaultEdisi' => $defaultEdisi,
            'defaultTanggal' => $today,
        ]);
    }

    /**
     * Upload PDF buletin secara manual.
     */
    public function storeUpload(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'edisi' => 'nullable|string|max:100',
            'periode' => 'required|in:pekanan,bulanan',
            'tanggal_terbit' => 'required|date',
            'penulis' => 'nullable|string|max:150',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string|max:1000',
            'konten' => 'nullable|string|max:50000',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'file_pdf' => 'required|file|mimes:pdf|max:20480',
            'is_published' => 'nullable|boolean',
        ], [
            'judul.required' => 'Judul buletin wajib diisi.',
            'file_pdf.required' => 'File PDF buletin wajib dipilih.',
            'file_pdf.mimes' => 'File buletin harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 20 MB.',
            'cover_image.max' => 'Ukuran sampul maksimal 5 MB.',
        ]);

        $pdfPath = $request->file('file_pdf')->store('buletins', 'public');
        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = ImageOptimizer::storeAsWebp($request->file('cover_image'), 'buletins/covers', 900, 82);
        }

        $judul = trim($validated['judul']);
        $edisi = !empty($validated['edisi'])
            ? trim($validated['edisi'])
            : HijriDate::formatEdition($this->getNextSequence($validated['periode']), $validated['tanggal_terbit']);

        Buletin::create([
            'judul' => $judul,
            'slug' => Buletin::generateUniqueSlug($judul),
            'edisi' => $edisi,
            'periode' => $validated['periode'],
            'tanggal_terbit' => $validated['tanggal_terbit'],
            'penulis' => !empty($validated['penulis']) ? trim($validated['penulis']) : null,
            'kategori' => !empty($validated['kategori']) ? trim($validated['kategori']) : null,
            'ringkasan' => !empty($validated['ringkasan']) ? trim($validated['ringkasan']) : null,
            'konten' => !empty($validated['konten']) ? trim($validated['konten']) : null,
            'cover_image' => $coverPath,
            'file_pdf' => $pdfPath,
            'sumber' => Buletin::SUMBER_UPLOAD,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()
            ->route('admin.buletin.index', ['tab' => 'daftar'])
            ->with('success', 'Buletin PDF berhasil diunggah ke rak perpustakaan!');
    }

    /**
     * Buat buletin dari teks (ketik/copas) lalu otomatis generate file PDF template & simpan ke database.
     */
    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'edisi' => 'nullable|string|max:100',
            'periode' => 'required|in:pekanan,bulanan',
            'tanggal_terbit' => 'required|date',
            'penulis' => 'nullable|string|max:150',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string|max:1000',
            'konten' => 'required|string|min:20|max:60000',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'is_published' => 'nullable|boolean',
        ], [
            'judul.required' => 'Judul buletin wajib diisi.',
            'konten.required' => 'Isi teks buletin wajib diisi untuk membuat template PDF.',
            'konten.min' => 'Isi teks buletin minimal 20 karakter.',
        ]);

        $judul = trim($validated['judul']);
        $slug = Buletin::generateUniqueSlug($judul);
        $konten = trim($validated['konten']);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = ImageOptimizer::storeAsWebp($request->file('cover_image'), 'buletins/covers', 900, 82);
        }

        $edisi = !empty($validated['edisi'])
            ? trim($validated['edisi'])
            : HijriDate::formatEdition($this->getNextSequence($validated['periode']), $validated['tanggal_terbit']);

        $pdfData = [
            'judul' => $judul,
            'edisi' => $edisi,
            'periode' => $validated['periode'],
            'penulis' => !empty($validated['penulis']) ? trim($validated['penulis']) : null,
            'kategori' => !empty($validated['kategori']) ? trim($validated['kategori']) : null,
            'ringkasan' => !empty($validated['ringkasan']) ? trim($validated['ringkasan']) : null,
        ];

        $pdfBinary = $this->renderTemplatePdf($pdfData, $konten, $validated['tanggal_terbit'])->output();
        $pdfPath = 'buletins/' . $slug . '-' . now()->format('YmdHis') . '.pdf';
        Storage::disk('public')->put($pdfPath, $pdfBinary);

        Buletin::create([
            'judul' => $judul,
            'slug' => $slug,
            'edisi' => $pdfData['edisi'],
            'periode' => $pdfData['periode'],
            'tanggal_terbit' => $validated['tanggal_terbit'],
            'penulis' => $pdfData['penulis'],
            'kategori' => $pdfData['kategori'],
            'ringkasan' => $pdfData['ringkasan'],
            'konten' => $konten,
            'cover_image' => $coverPath,
            'file_pdf' => $pdfPath,
            'sumber' => Buletin::SUMBER_TEMPLATE,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()
            ->route('admin.buletin.index', ['tab' => 'daftar'])
            ->with('success', 'Buletin dari template PDF berhasil dibuat dan disimpan ke rak buletin!');
    }

    /**
     * Download langsung hasil template PDF tanpa menyimpan ke DB dan tanpa membuka tab baru.
     */
    public function downloadTemplatePreview(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'edisi' => 'nullable|string|max:100',
            'periode' => 'required|in:pekanan,bulanan',
            'tanggal_terbit' => 'required|date',
            'penulis' => 'nullable|string|max:150',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string|max:1000',
            'konten' => 'required|string|min:10|max:60000',
        ], [
            'judul.required' => 'Judul buletin wajib diisi untuk membuat PDF.',
            'konten.required' => 'Isi teks buletin wajib diisi untuk membuat PDF.',
        ]);

        if (empty($validated['edisi'])) {
            $validated['edisi'] = HijriDate::formatEdition(
                $this->getNextSequence($validated['periode']),
                $validated['tanggal_terbit']
            );
        }

        $pdf = $this->renderTemplatePdf($validated, trim($validated['konten']), $validated['tanggal_terbit']);
        $filename = Str::slug($validated['judul'] . (!empty($validated['edisi']) ? '-' . $validated['edisi'] : ''));

        return $pdf->download(($filename ?: 'buletin-al-futuh') . '.pdf');
    }

    public function update(Request $request, $id)
    {
        $buletin = Buletin::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'edisi' => 'nullable|string|max:100',
            'periode' => 'required|in:pekanan,bulanan',
            'tanggal_terbit' => 'required|date',
            'penulis' => 'nullable|string|max:150',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string|max:1000',
            'konten' => 'nullable|string|max:60000',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'file_pdf' => 'nullable|file|mimes:pdf|max:20480',
            'regenerate_pdf' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        $judul = trim($validated['judul']);
        $konten = !empty($validated['konten']) ? trim($validated['konten']) : null;
        $coverPath = $buletin->cover_image;
        $pdfPath = $buletin->file_pdf;

        if ($request->hasFile('cover_image')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = ImageOptimizer::storeAsWebp($request->file('cover_image'), 'buletins/covers', 900, 82);
        }

        if ($request->hasFile('file_pdf')) {
            if ($pdfPath) {
                Storage::disk('public')->delete($pdfPath);
            }
            $pdfPath = $request->file('file_pdf')->store('buletins', 'public');
        } elseif ($request->boolean('regenerate_pdf') && !empty($konten)) {
            $pdfBinary = $this->renderTemplatePdf([
                'judul' => $judul,
                'edisi' => $validated['edisi'] ?? null,
                'periode' => $validated['periode'],
                'penulis' => $validated['penulis'] ?? null,
                'kategori' => $validated['kategori'] ?? null,
                'ringkasan' => $validated['ringkasan'] ?? null,
            ], $konten, $validated['tanggal_terbit'])->output();

            if ($pdfPath) {
                Storage::disk('public')->delete($pdfPath);
            }
            $pdfPath = 'buletins/' . $buletin->slug . '-' . now()->format('YmdHis') . '.pdf';
            Storage::disk('public')->put($pdfPath, $pdfBinary);
        }

        $buletin->update([
            'judul' => $judul,
            'slug' => $buletin->judul !== $judul ? Buletin::generateUniqueSlug($judul, $buletin->id) : $buletin->slug,
            'edisi' => !empty($validated['edisi']) ? trim($validated['edisi']) : null,
            'periode' => $validated['periode'],
            'tanggal_terbit' => $validated['tanggal_terbit'],
            'penulis' => !empty($validated['penulis']) ? trim($validated['penulis']) : null,
            'kategori' => !empty($validated['kategori']) ? trim($validated['kategori']) : null,
            'ringkasan' => !empty($validated['ringkasan']) ? trim($validated['ringkasan']) : null,
            'konten' => $konten,
            'cover_image' => $coverPath,
            'file_pdf' => $pdfPath,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.buletin.index', ['tab' => 'daftar'])
            ->with('success', 'Data buletin berhasil diperbarui!');
    }

    public function download($id)
    {
        $buletin = Buletin::findOrFail($id);

        if ($buletin->file_pdf && Storage::disk('public')->exists($buletin->file_pdf)) {
            return Storage::disk('public')->download(
                $buletin->file_pdf,
                $buletin->download_filename,
                ['Content-Type' => 'application/pdf']
            );
        }

        if (!empty($buletin->konten)) {
            $pdf = $this->renderTemplatePdf($buletin->toArray(), $buletin->konten, $buletin->tanggal_terbit?->toDateString() ?? now()->toDateString());
            return $pdf->download($buletin->download_filename);
        }

        return back()->with('error', 'File PDF buletin tidak ditemukan.');
    }

    public function destroy($id)
    {
        $buletin = Buletin::findOrFail($id);
        if ($buletin->cover_image) {
            Storage::disk('public')->delete($buletin->cover_image);
        }
        if ($buletin->file_pdf) {
            Storage::disk('public')->delete($buletin->file_pdf);
        }
        $buletin->delete();

        return redirect()
            ->route('admin.buletin.index', ['tab' => 'daftar'])
            ->with('success', 'Buletin berhasil dihapus.');
    }

    /**
     * Endpoint JSON untuk menghitung edisi otomatis (urutan 01 + Masehi + Hijriah) saat admin mengubah periode/tanggal.
     */
    public function previewEdition(Request $request)
    {
        $periode = $request->query('periode') === Buletin::PERIODE_BULANAN
            ? Buletin::PERIODE_BULANAN
            : Buletin::PERIODE_PEKANAN;
        $tanggal = $request->query('tanggal', now()->toDateString());

        try {
            $carbon = Carbon::parse($tanggal);
        } catch (\Throwable $e) {
            $carbon = now();
        }

        $seq = Schema::hasTable('buletins') ? $this->getNextSequence($periode) : 1;

        return response()->json([
            'sequence' => str_pad((string) $seq, 2, '0', STR_PAD_LEFT),
            'edisi' => HijriDate::formatEdition($seq, $carbon),
            'masehi' => $carbon->copy()->locale('id')->translatedFormat('F Y'),
            'hijriah' => HijriDate::formatMonthYear($carbon),
            'tanggal_hijriah' => HijriDate::formatFull($carbon),
        ]);
    }

    private function getNextSequence(string $periode): int
    {
        return Buletin::where('periode', $periode)->count() + 1;
    }

    private function renderTemplatePdf(array $meta, string $konten, string $tanggal)
    {
        $carbon = Carbon::parse($tanggal)->locale('id');
        $tanggalFormatted = $carbon->translatedFormat('d F Y');
        $tanggalHijriah = HijriDate::formatFull($carbon);

        return Pdf::loadView('pdf.buletin-template', [
            'buletin' => $meta,
            'blocks' => Buletin::parseContentBlocks($konten),
            'tanggalFormatted' => $tanggalFormatted,
            'tanggalHijriah' => $tanggalHijriah,
        ])->setPaper('a4', 'portrait');
    }
}
