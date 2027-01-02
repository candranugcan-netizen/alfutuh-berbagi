<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kajian;
use App\Models\KajianGallery;
use App\Services\ImageOptimizer;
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
        }
    }

    protected function ensureGalleryTableExists(): void
    {
        if (!Schema::hasTable('kajian_galleries')) {
            Schema::create('kajian_galleries', function (Blueprint $table) {
                $table->id();
                $table->string('foto', 500);
                $table->json('fotos')->nullable();
                $table->date('tanggal');
                $table->string('lokasi', 200)->nullable();
                $table->text('caption')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('kajian_galleries', 'fotos')) {
            Schema::table('kajian_galleries', function (Blueprint $table) {
                $table->json('fotos')->nullable()->after('foto');
            });
        }
    }

    public function index(Request $request)
    {
        $this->ensureTableExists();
        $this->ensureGalleryTableExists();

        $activeTab = $request->query('tab') === 'galeri' ? 'galeri' : 'jadwal';

        $jadwalQuery = Kajian::where('jenis', 'jadwal')
            ->latest('tanggal')
            ->latest('id');

        if ($request->filled('q') && $activeTab === 'jadwal') {
            $search = trim($request->q);
            $jadwalQuery->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pemateri', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $kajians = $jadwalQuery->paginate(12, ['*'], 'jadwal_page')->withQueryString();

        $galleryQuery = KajianGallery::orderByDesc('tanggal')->orderByDesc('id');
        if ($request->filled('qg') && $activeTab === 'galeri') {
            $searchG = trim($request->qg);
            $galleryQuery->where(function ($q) use ($searchG) {
                $q->where('lokasi', 'like', "%{$searchG}%")
                  ->orWhere('caption', 'like', "%{$searchG}%");
            });
        }

        $galleries = $galleryQuery->paginate(18, ['*'], 'galeri_page')->withQueryString();

        $jadwalCount = Kajian::where('jenis', 'jadwal')->count();
        $galleryCount = KajianGallery::count();

        return view('admin.kajian.index', compact(
            'kajians',
            'galleries',
            'activeTab',
            'jadwalCount',
            'galleryCount'
        ));
    }

    public function store(Request $request)
    {
        $this->ensureTableExists();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pemateri' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'waktu' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:200',
            'link_media' => 'nullable|url|max:500',
            'rangkuman' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ], [
            'judul.required' => 'Judul kajian wajib diisi.',
            'link_media.url' => 'Tautan media harus berupa URL yang valid (diawali http:// atau https://).',
        ]);

        Kajian::create([
            'jenis' => 'jadwal',
            'judul' => trim($validated['judul']),
            'pemateri' => $validated['pemateri'] ?? null,
            'tanggal' => $validated['tanggal'] ?? null,
            'waktu' => $validated['waktu'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'link_media' => $validated['link_media'] ?? null,
            'rangkuman' => $validated['rangkuman'] ?? null,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.kajian.index', ['tab' => 'jadwal'])
            ->with('success', 'Jadwal kajian berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $this->ensureTableExists();

        $kajian = Kajian::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pemateri' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'waktu' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:200',
            'link_media' => 'nullable|url|max:500',
            'rangkuman' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ]);

        $kajian->update([
            'jenis' => 'jadwal',
            'judul' => trim($validated['judul']),
            'pemateri' => $validated['pemateri'] ?? null,
            'tanggal' => $validated['tanggal'] ?? null,
            'waktu' => $validated['waktu'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'link_media' => $validated['link_media'] ?? null,
            'rangkuman' => $validated['rangkuman'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.kajian.index', ['tab' => 'jadwal'])
            ->with('success', 'Jadwal kajian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->ensureTableExists();

        $kajian = Kajian::findOrFail($id);
        if ($kajian->file_pdf) {
            Storage::disk('public')->delete($kajian->file_pdf);
        }
        $kajian->delete();

        return redirect()->route('admin.kajian.index', ['tab' => 'jadwal'])
            ->with('success', 'Jadwal kajian berhasil dihapus.');
    }

    public function storeGallery(Request $request)
    {
        $this->ensureGalleryTableExists();

        $validated = $request->validate([
            'fotos' => 'required|array|min:1|max:20',
            'fotos.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'tanggal' => 'required|date',
            'lokasi' => 'nullable|string|max:200',
            'caption' => 'nullable|string|max:2000',
            'is_published' => 'nullable|boolean',
        ], [
            'fotos.required' => 'Pilih minimal 1 foto untuk diunggah.',
            'fotos.max' => 'Maksimal 20 foto dalam satu kali unggah.',
            'fotos.*.image' => 'Semua file harus berupa gambar yang valid.',
            'fotos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'fotos.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
            'tanggal.required' => 'Tanggal foto wajib diisi.',
        ]);

        $isPublished = $request->boolean('is_published', true);
        $webpPaths = [];

        foreach ($request->file('fotos') as $file) {
            $webpPaths[] = ImageOptimizer::storeAsWebp($file, 'kajian-gallery', 1400, 82);
        }

        KajianGallery::create([
            'foto' => $webpPaths[0],
            'fotos' => $webpPaths,
            'tanggal' => $validated['tanggal'],
            'lokasi' => !empty($validated['lokasi']) ? trim($validated['lokasi']) : null,
            'caption' => !empty($validated['caption']) ? trim($validated['caption']) : null,
            'is_published' => $isPublished,
        ]);

        $uploadedCount = count($webpPaths);

        return redirect()->route('admin.kajian.index', ['tab' => 'galeri'])
            ->with('success', "1 postingan galeri ({$uploadedCount} foto WebP) berhasil diunggah!");
    }

    public function updateGallery(Request $request, $id)
    {
        $this->ensureGalleryTableExists();

        $gallery = KajianGallery::findOrFail($id);

        $validated = $request->validate([
            'fotos' => 'nullable|array|max:20',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'remove_fotos' => 'nullable|array',
            'remove_fotos.*' => 'string',
            'tanggal' => 'required|date',
            'lokasi' => 'nullable|string|max:200',
            'caption' => 'nullable|string|max:2000',
            'is_published' => 'nullable|boolean',
        ], [
            'fotos.max' => 'Maksimal 20 foto dalam satu kali unggah.',
            'fotos.*.image' => 'Semua file harus berupa gambar yang valid.',
            'fotos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'fotos.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
            'tanggal.required' => 'Tanggal foto wajib diisi.',
        ]);

        $currentPaths = $gallery->all_foto_paths;
        $toRemove = $validated['remove_fotos'] ?? [];

        if (!empty($toRemove)) {
            foreach ($toRemove as $removePath) {
                if (in_array($removePath, $currentPaths, true)) {
                    Storage::disk('public')->delete($removePath);
                }
            }
            $currentPaths = array_values(array_diff($currentPaths, $toRemove));
        }

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $file) {
                $currentPaths[] = ImageOptimizer::storeAsWebp($file, 'kajian-gallery', 1400, 82);
            }
        }

        if (empty($currentPaths)) {
            return redirect()->back()->withErrors(['fotos' => 'Minimal harus tersisa 1 foto pada postingan galeri.']);
        }

        $gallery->update([
            'foto' => $currentPaths[0],
            'fotos' => $currentPaths,
            'tanggal' => $validated['tanggal'],
            'lokasi' => !empty($validated['lokasi']) ? trim($validated['lokasi']) : null,
            'caption' => !empty($validated['caption']) ? trim($validated['caption']) : null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.kajian.index', ['tab' => 'galeri'])
            ->with('success', 'Postingan galeri kajian berhasil diperbarui!');
    }

    public function destroyGallery($id)
    {
        $this->ensureGalleryTableExists();

        $gallery = KajianGallery::findOrFail($id);
        foreach ($gallery->all_foto_paths as $path) {
            Storage::disk('public')->delete($path);
        }
        $gallery->delete();

        return redirect()->route('admin.kajian.index', ['tab' => 'galeri'])
            ->with('success', 'Postingan galeri kajian berhasil dihapus.');
    }
}
