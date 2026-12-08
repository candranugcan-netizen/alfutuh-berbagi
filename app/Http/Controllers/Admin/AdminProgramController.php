<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\KategoriKeuangan;
use App\Services\ImageOptimizer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProgramController extends Controller
{
    protected function ensureStoryColumnsExist(): void
    {
        if (Schema::hasTable('programs')) {
            Schema::table('programs', function (Blueprint $table) {
                if (!Schema::hasColumn('programs', 'foto_cerita_1')) {
                    $table->string('foto_cerita_1', 500)->nullable()->after('banner');
                }
                if (!Schema::hasColumn('programs', 'foto_cerita_2')) {
                    $table->string('foto_cerita_2', 500)->nullable()->after('foto_cerita_1');
                }
                if (!Schema::hasColumn('programs', 'foto_cerita_3')) {
                    $table->string('foto_cerita_3', 500)->nullable()->after('foto_cerita_2');
                }
            });
        }
    }

    /**
     * Daftar Semua Program Donasi
     */
    public function index()
    {
        $this->ensureStoryColumnsExist();
        $programs = Program::withCount('verifiedDonations')
            ->withSum('penyalurans', 'nominal')
            ->orderBy('urutan')
            ->latest('id')
            ->get();

        return view('admin.programs.index', compact('programs'));
    }

    /**
     * Form Tambah Program Baru
     */
    public function create()
    {
        return view('admin.programs.create');
    }

    /**
     * Simpan Program Baru
     */
    public function store(Request $request)
    {
        $this->ensureStoryColumnsExist();

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'icon' => 'nullable|string|max:10',
            'ringkasan' => 'required|string|max:300',
            'deskripsi' => 'required|string',
            'target_dana' => 'required|integer|min:0',
            'tipe_target' => 'required|in:berkelanjutan,terbatas',
            'tenggat_waktu' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_cerita_1' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_cerita_2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_cerita_3' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        try {
            $slug = Str::slug($validated['nama']);
            if (empty($slug)) {
                $slug = 'program-' . time();
            }

            // Cek keunikan slug
            $count = Program::where('slug', 'like', "{$slug}%")->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }

            $bannerPath = null;
            if ($request->hasFile('banner')) {
                // Pastikan direktori programs di disk public ada dan bisa ditulis
                $bannerPath = ImageOptimizer::storeAsWebp($request->file('banner'), 'programs');
            }

            $fotoCerita1 = $request->hasFile('foto_cerita_1') ? ImageOptimizer::storeAsWebp($request->file('foto_cerita_1'), 'programs/cerita') : null;
            $fotoCerita2 = $request->hasFile('foto_cerita_2') ? ImageOptimizer::storeAsWebp($request->file('foto_cerita_2'), 'programs/cerita') : null;
            $fotoCerita3 = $request->hasFile('foto_cerita_3') ? ImageOptimizer::storeAsWebp($request->file('foto_cerita_3'), 'programs/cerita') : null;

            $maxUrutan = (int) Program::max('urutan');

            $icon = $validated['icon'] ?? $request->input('icon') ?: '🤲';

            $program = Program::create([
                'nama' => $validated['nama'],
                'slug' => $slug,
                'kategori' => $validated['kategori'],
                'icon' => $icon,
                'ringkasan' => $validated['ringkasan'],
                'deskripsi' => $validated['deskripsi'],
                'target_dana' => $validated['target_dana'],
                'dana_terkumpul' => 0,
                'banner' => $bannerPath,
                'foto_cerita_1' => $fotoCerita1,
                'foto_cerita_2' => $fotoCerita2,
                'foto_cerita_3' => $fotoCerita3,
                'tipe_target' => $validated['tipe_target'],
                'tenggat_waktu' => $validated['tenggat_waktu'] ?? null,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active', true),
                'urutan' => $maxUrutan + 1,
            ]);

            // Buat kategori keuangan jika model dan tabel tersedia
            try {
                KategoriKeuangan::firstOrCreate(['nama_kategori' => $validated['nama']]);
            } catch (\Throwable $katEx) {
                \Log::warning('Gagal membuat auto KategoriKeuangan untuk program baru: ' . $katEx->getMessage());
            }

            return redirect()->route('admin.programs.index')->with('success', 'Program donasi "' . $validated['nama'] . '" berhasil ditambahkan!');
        } catch (\Throwable $e) {
            \Log::error('Error store program baru: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->except(['banner'])
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan program baru: ' . $e->getMessage());
        }
    }

    /**
     * Form Edit Program
     */
    public function edit($id)
    {
        $this->ensureStoryColumnsExist();
        $program = Program::findOrFail($id);
        return view('admin.programs.edit', compact('program'));
    }

    /**
     * Update Data Program
     */
    public function update(Request $request, $id)
    {
        $this->ensureStoryColumnsExist();
        $program = Program::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'icon' => 'nullable|string|max:10',
            'ringkasan' => 'required|string|max:300',
            'deskripsi' => 'required|string',
            'target_dana' => 'required|integer|min:0',
            'dana_terkumpul' => 'required|integer|min:0',
            'tipe_target' => 'required|in:berkelanjutan,terbatas',
            'tenggat_waktu' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_cerita_1' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_cerita_2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_cerita_3' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'remove_foto_cerita_1' => 'nullable|boolean',
            'remove_foto_cerita_2' => 'nullable|boolean',
            'remove_foto_cerita_3' => 'nullable|boolean',
        ]);

        try {
            if ($request->hasFile('banner')) {
                if ($program->banner && Storage::disk('public')->exists($program->banner)) {
                    Storage::disk('public')->delete($program->banner);
                }
                $validated['banner'] = ImageOptimizer::storeAsWebp($request->file('banner'), 'programs');
            }

            foreach (['foto_cerita_1', 'foto_cerita_2', 'foto_cerita_3'] as $field) {
                $removeKey = 'remove_' . $field;
                if ($request->boolean($removeKey) && $program->{$field}) {
                    Storage::disk('public')->delete($program->{$field});
                    $validated[$field] = null;
                }
                if ($request->hasFile($field)) {
                    if ($program->{$field} && Storage::disk('public')->exists($program->{$field})) {
                        Storage::disk('public')->delete($program->{$field});
                    }
                    $validated[$field] = ImageOptimizer::storeAsWebp($request->file($field), 'programs/cerita');
                }
            }

            $validated['icon'] = $validated['icon'] ?? $request->input('icon') ?: ($program->icon ?: '🤲');
            $validated['tenggat_waktu'] = $validated['tenggat_waktu'] ?? null;
            $validated['is_featured'] = $request->boolean('is_featured');
            $validated['is_active'] = $request->boolean('is_active');

            $program->update($validated);

            return redirect()->route('admin.programs.index')->with('success', 'Program donasi berhasil diperbarui!');
        } catch (\Throwable $e) {
            \Log::error('Error update program: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'program_id' => $id,
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui program: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Program
     */
    public function destroy($id)
    {
        $program = Program::findOrFail($id);

        foreach (['banner', 'foto_cerita_1', 'foto_cerita_2', 'foto_cerita_3'] as $field) {
            if ($program->{$field} && Storage::disk('public')->exists($program->{$field})) {
                Storage::disk('public')->delete($program->{$field});
            }
        }

        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program donasi telah dihapus.');
    }
}
