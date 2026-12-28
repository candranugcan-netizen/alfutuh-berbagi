<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kajian;
use App\Models\KajianGallery;
use App\Models\KajianGalleryPhoto;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminKajianController extends Controller
{
    protected function ensureTablesExist(): void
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

        if (!Schema::hasTable('kajian_galleries')) {
            Schema::create('kajian_galleries', function (Blueprint $table) {
                $table->id();
                $table->text('caption')->nullable();
                $table->dateTime('foto_at')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('kajian_gallery_photos')) {
            Schema::create('kajian_gallery_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kajian_gallery_id')->constrained('kajian_galleries')->cascadeOnDelete();
                $table->string('path', 500);
                $table->unsignedInteger('urutan')->default(0);
                $table->timestamps();
            });
        }
    }

    public function index(Request $request)
    {
        $this->ensureTablesExist();

        $activeTab = in_array($request->query('tab'), ['jadwal', 'galeri'], true)
            ? $request->query('tab')
            : 'jadwal';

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

        $kajians = $jadwalQuery->paginate(15, ['*'], 'jadwal_page')->withQueryString();

        $galeris = KajianGallery::with('photos')
            ->orderByRaw('CASE WHEN foto_at IS NULL THEN 1 ELSE 0 END')
            ->orderByDesc('foto_at')
            ->latest('id')
            ->paginate(12, ['*'], 'galeri_page')
            ->withQueryString();

        $counts = [
            'jadwal' => Kajian::where('jenis', 'jadwal')->count(),
            'galeri' => KajianGallery::count(),
        ];

        return view('admin.kajian.index', compact('activeTab', 'kajians', 'galeris', 'counts'));
    }

    public function store(Request $request)
    {
        $this->ensureTablesExist();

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
        $this->ensureTablesExist();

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
        ], [
            'judul.required' => 'Judul kajian wajib diisi.',
            'link_media.url' => 'Tautan media harus berupa URL yang valid (diawali http:// atau https://).',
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
        $this->ensureTablesExist();

        $kajian = Kajian::findOrFail($id);
        if ($kajian->file_pdf) {
            Storage::disk('public')->delete($kajian->file_pdf);
        }
        $kajian->delete();

        return redirect()->route('admin.kajian.index', ['tab' => 'jadwal'])
            ->with('success', 'Jadwal kajian berhasil dihapus.');
    }

    /**
     * Simpan Postingan Galeri Kajian Baru (Multi-Image, Auto-Compress ke WebP)
     */
    public function storeGallery(Request $request)
    {
        $this->ensureTablesExist();

        $validated = $request->validate([
            'caption' => 'nullable|string|max:2000',
            'foto_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
            'images' => 'required|array|min:1|max:20',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ], [
            'images.required' => 'Pilih minimal 1 foto untuk galeri kajian.',
            'images.max' => 'Maksimal 20 foto per postingan galeri.',
            'images.*.image' => 'Semua file harus berupa gambar yang valid.',
            'images.*.max' => 'Ukuran masing-masing gambar maksimal 10 MB.',
        ]);

        $gallery = KajianGallery::create([
            'caption' => filled($validated['caption'] ?? null) ? trim($validated['caption']) : null,
            'foto_at' => $validated['foto_at'] ?? now(),
            'is_published' => $request->boolean('is_published', true),
        ]);

        $urutan = 1;
        foreach ($request->file('images', []) as $file) {
            $path = $this->storeAsWebp($file, 'kajian-galeri');
            KajianGalleryPhoto::create([
                'kajian_gallery_id' => $gallery->id,
                'path' => $path,
                'urutan' => $urutan++,
            ]);
        }

        return redirect()->route('admin.kajian.index', ['tab' => 'galeri'])
            ->with('success', 'Postingan galeri kajian berhasil diunggah (otomatis dikompres ke WebP)!');
    }

    /**
     * Perbarui Postingan Galeri Kajian (Caption, Waktu, Tambah/Hapus Foto)
     */
    public function updateGallery(Request $request, $id)
    {
        $this->ensureTablesExist();

        $gallery = KajianGallery::with('photos')->findOrFail($id);

        $validated = $request->validate([
            'caption' => 'nullable|string|max:2000',
            'foto_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'delete_photos' => 'nullable|array',
            'delete_photos.*' => 'integer',
        ], [
            'images.*.image' => 'Semua file harus berupa gambar yang valid.',
            'images.*.max' => 'Ukuran masing-masing gambar maksimal 10 MB.',
        ]);

        $gallery->update([
            'caption' => filled($validated['caption'] ?? null) ? trim($validated['caption']) : null,
            'foto_at' => $validated['foto_at'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        $deleteIds = $request->input('delete_photos', []);
        if (!empty($deleteIds)) {
            $toDelete = KajianGalleryPhoto::where('kajian_gallery_id', $gallery->id)
                ->whereIn('id', $deleteIds)
                ->get();

            foreach ($toDelete as $photo) {
                Storage::disk('public')->delete($photo->path);
                $photo->delete();
            }
        }

        if ($request->hasFile('images')) {
            $nextOrder = (int) KajianGalleryPhoto::where('kajian_gallery_id', $gallery->id)->max('urutan') + 1;
            foreach ($request->file('images') as $file) {
                $path = $this->storeAsWebp($file, 'kajian-galeri');
                KajianGalleryPhoto::create([
                    'kajian_gallery_id' => $gallery->id,
                    'path' => $path,
                    'urutan' => $nextOrder++,
                ]);
            }
        }

        return redirect()->route('admin.kajian.index', ['tab' => 'galeri'])
            ->with('success', 'Postingan galeri kajian berhasil diperbarui!');
    }

    /**
     * Hapus Postingan Galeri beserta seluruh file foto
     */
    public function destroyGallery($id)
    {
        $this->ensureTablesExist();

        $gallery = KajianGallery::with('photos')->findOrFail($id);
        foreach ($gallery->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }
        $gallery->delete();

        return redirect()->route('admin.kajian.index', ['tab' => 'galeri'])
            ->with('success', 'Postingan galeri kajian berhasil dihapus.');
    }

    /**
     * Kompres dan simpan gambar menjadi format WebP (maks sisi 1280px, kualitas 82).
     * Fallback ke file asli apabila ekstensi GD/imagewebp tidak tersedia.
     */
    protected function storeAsWebp(UploadedFile $file, string $directory, int $maxSize = 1280, int $quality = 82): string
    {
        if (!function_exists('imagewebp') || !function_exists('imagecreatefromstring')) {
            return $file->store($directory, 'public');
        }

        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false) {
            return $file->store($directory, 'public');
        }

        $source = @imagecreatefromstring($raw);
        if (!$source) {
            return $file->store($directory, 'public');
        }

        // Perbaiki orientasi EXIF untuk foto JPEG dari kamera HP
        if (function_exists('exif_read_data') && in_array(strtolower($file->getClientOriginalExtension()), ['jpg', 'jpeg'], true)) {
            $exif = @exif_read_data($file->getRealPath());
            $orientation = $exif['Orientation'] ?? null;
            if ($orientation === 3) {
                $rotated = @imagerotate($source, 180, 0);
                if ($rotated) {
                    imagedestroy($source);
                    $source = $rotated;
                }
            } elseif ($orientation === 6) {
                $rotated = @imagerotate($source, -90, 0);
                if ($rotated) {
                    imagedestroy($source);
                    $source = $rotated;
                }
            } elseif ($orientation === 8) {
                $rotated = @imagerotate($source, 90, 0);
                if ($rotated) {
                    imagedestroy($source);
                    $source = $rotated;
                }
            }
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);

        if ($origWidth > $maxSize || $origHeight > $maxSize) {
            if ($origWidth >= $origHeight) {
                $newWidth = $maxSize;
                $newHeight = (int) round(($origHeight / $origWidth) * $maxSize);
            } else {
                $newHeight = $maxSize;
                $newWidth = (int) round(($origWidth / $origHeight) * $maxSize);
            }

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($source);
            $source = $resized;
        } elseif (!imageistruecolor($source)) {
            $trueColor = imagecreatetruecolor($origWidth, $origHeight);
            imagealphablending($trueColor, false);
            imagesavealpha($trueColor, true);
            imagecopy($trueColor, $source, 0, 0, 0, 0, $origWidth, $origHeight);
            imagedestroy($source);
            $source = $trueColor;
        }

        ob_start();
        $ok = imagewebp($source, null, $quality);
        $webpData = ob_get_clean();
        imagedestroy($source);

        if (!$ok || empty($webpData)) {
            return $file->store($directory, 'public');
        }

        $filename = trim($directory, '/') . '/' . date('Ymd_His') . '_' . Str::random(10) . '.webp';
        Storage::disk('public')->put($filename, $webpData);

        return $filename;
    }
}
