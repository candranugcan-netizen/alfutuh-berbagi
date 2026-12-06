<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kajian;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminKajianController extends Controller
{
    protected function ensureTableExists(): void
    {
        if (!Schema::hasTable('kajians')) {
            Schema::create('kajians', function (Blueprint $table) {
                $table->id();
                $table->string('jenis', 30)->default('jadwal');
                $table->string('judul');
                $table->string('pemateri')->nullable();
                $table->date('tanggal')->nullable();
                $table->string('waktu', 100)->nullable();
                $table->string('lokasi', 200)->nullable();
                $table->string('link_media', 500)->nullable();
                $table->string('durasi', 50)->nullable();
                $table->longText('rangkuman')->nullable();
                $table->string('file_pdf', 500)->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('kajians', 'file_pdf')) {
            Schema::table('kajians', function (Blueprint $table) {
                $table->string('file_pdf', 500)->nullable()->after('rangkuman');
            });
        }
    }

    public function index(Request $request)
    {
        $this->ensureTableExists();

        $jenis = $request->query('jenis', 'all');
        $query = Kajian::latest('tanggal')->latest('id');

        if ($jenis && $jenis !== 'all') {
            $query->where('jenis', $jenis);
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pemateri', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $kajians = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => Kajian::count(),
            'jadwal' => Kajian::where('jenis', 'jadwal')->count(),
            'rekaman' => Kajian::where('jenis', 'rekaman')->count(),
            'rangkuman' => Kajian::where('jenis', 'rangkuman')->count(),
        ];

        return view('admin.kajian.index', compact('kajians', 'jenis', 'counts'));
    }

    public function store(Request $request)
    {
        $this->ensureTableExists();

        $validated = $request->validate([
            'jenis' => 'required|in:jadwal,rekaman,rangkuman',
            'judul' => 'required|string|max:255',
            'pemateri' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'waktu' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:200',
            'link_media' => 'nullable|url|max:500',
            'durasi' => 'nullable|string|max:50',
            'rangkuman' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'is_published' => 'nullable|boolean',
        ], [
            'judul.required' => 'Judul kajian wajib diisi.',
            'link_media.url' => 'Tautan media harus berupa URL yang valid (diawali http:// atau https://).',
            'file_pdf.mimes' => 'File rangkuman harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 10 MB.',
        ]);

        $pdfPath = $request->hasFile('file_pdf')
            ? $request->file('file_pdf')->store('kajian-pdf', 'public')
            : null;

        Kajian::create([
            'jenis' => $validated['jenis'],
            'judul' => trim($validated['judul']),
            'pemateri' => $validated['pemateri'] ?? null,
            'tanggal' => $validated['tanggal'] ?? null,
            'waktu' => $validated['waktu'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'link_media' => $validated['link_media'] ?? null,
            'durasi' => $validated['durasi'] ?? null,
            'rangkuman' => $validated['rangkuman'] ?? null,
            'file_pdf' => $pdfPath,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.kajian.index', ['jenis' => $validated['jenis']])
            ->with('success', 'Data kajian berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $this->ensureTableExists();

        $kajian = Kajian::findOrFail($id);

        $validated = $request->validate([
            'jenis' => 'required|in:jadwal,rekaman,rangkuman',
            'judul' => 'required|string|max:255',
            'pemateri' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'waktu' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:200',
            'link_media' => 'nullable|url|max:500',
            'durasi' => 'nullable|string|max:50',
            'rangkuman' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'remove_pdf' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ], [
            'file_pdf.mimes' => 'File rangkuman harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 10 MB.',
        ]);

        $pdfPath = $kajian->file_pdf;
        if ($request->boolean('remove_pdf') && $pdfPath) {
            Storage::disk('public')->delete($pdfPath);
            $pdfPath = null;
        }
        if ($request->hasFile('file_pdf')) {
            if ($pdfPath) {
                Storage::disk('public')->delete($pdfPath);
            }
            $pdfPath = $request->file('file_pdf')->store('kajian-pdf', 'public');
        }

        $kajian->update([
            'jenis' => $validated['jenis'],
            'judul' => trim($validated['judul']),
            'pemateri' => $validated['pemateri'] ?? null,
            'tanggal' => $validated['tanggal'] ?? null,
            'waktu' => $validated['waktu'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'link_media' => $validated['link_media'] ?? null,
            'durasi' => $validated['durasi'] ?? null,
            'rangkuman' => $validated['rangkuman'] ?? null,
            'file_pdf' => $pdfPath,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.kajian.index', ['jenis' => $validated['jenis']])
            ->with('success', 'Data kajian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->ensureTableExists();

        $kajian = Kajian::findOrFail($id);
        if ($kajian->file_pdf) {
            Storage::disk('public')->delete($kajian->file_pdf);
        }
        $kajian->delete();

        return redirect()->back()->with('success', 'Data kajian berhasil dihapus.');
    }
}
