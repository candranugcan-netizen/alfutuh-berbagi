<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kabar;
use App\Models\Program;
use App\Services\ImageOptimizer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminKabarController extends Controller
{
    protected function ensureColumnsExist(): void
    {
        if (Schema::hasTable('kabars')) {
            Schema::table('kabars', function (Blueprint $table) {
                if (!Schema::hasColumn('kabars', 'foto_2')) {
                    $table->string('foto_2', 500)->nullable()->after('foto');
                }
                if (!Schema::hasColumn('kabars', 'foto_3')) {
                    $table->string('foto_3', 500)->nullable()->after('foto_2');
                }
            });
        }
    }

    public function index()
    {
        $this->ensureColumnsExist();
        $kabars = Kabar::with('program')->latest('tanggal')->get();
        return view('admin.kabars.index', compact('kabars'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)->orderBy('nama')->get();
        return view('admin.kabars.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $this->ensureColumnsExist();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'program_id' => 'nullable|exists:programs,id',
            'tanggal' => 'required|date',
            'ringkasan' => 'nullable|string|max:300',
            'konten' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_3' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_published' => 'nullable|boolean',
        ]);

        $slug = Str::slug($validated['judul']);
        $count = Kabar::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $fotoPath = $request->hasFile('foto') ? ImageOptimizer::storeAsWebp($request->file('foto'), 'kabars') : null;
        $foto2Path = $request->hasFile('foto_2') ? ImageOptimizer::storeAsWebp($request->file('foto_2'), 'kabars') : null;
        $foto3Path = $request->hasFile('foto_3') ? ImageOptimizer::storeAsWebp($request->file('foto_3'), 'kabars') : null;

        Kabar::create([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'program_id' => $validated['program_id'],
            'tanggal' => $validated['tanggal'],
            'ringkasan' => $validated['ringkasan'],
            'konten' => $validated['konten'],
            'foto' => $fotoPath,
            'foto_2' => $foto2Path,
            'foto_3' => $foto3Path,
            'penulis' => Auth::user()->name ?? 'Admin Al Futuh',
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.kabar.index')->with('success', 'Kabar terbaru berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $this->ensureColumnsExist();
        $kabar = Kabar::findOrFail($id);
        $programs = Program::where('is_active', true)->orderBy('nama')->get();
        return view('admin.kabars.edit', compact('kabar', 'programs'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureColumnsExist();
        $kabar = Kabar::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'program_id' => 'nullable|exists:programs,id',
            'tanggal' => 'required|date',
            'ringkasan' => 'nullable|string|max:300',
            'konten' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_3' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'remove_foto_2' => 'nullable|boolean',
            'remove_foto_3' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('foto')) {
            if ($kabar->foto && Storage::disk('public')->exists($kabar->foto)) {
                Storage::disk('public')->delete($kabar->foto);
            }
            $validated['foto'] = ImageOptimizer::storeAsWebp($request->file('foto'), 'kabars');
        }

        foreach (['foto_2', 'foto_3'] as $field) {
            $removeKey = 'remove_' . $field;
            if ($request->boolean($removeKey) && $kabar->{$field}) {
                Storage::disk('public')->delete($kabar->{$field});
                $validated[$field] = null;
            }
            if ($request->hasFile($field)) {
                if ($kabar->{$field} && Storage::disk('public')->exists($kabar->{$field})) {
                    Storage::disk('public')->delete($kabar->{$field});
                }
                $validated[$field] = ImageOptimizer::storeAsWebp($request->file($field), 'kabars');
            }
        }

        $validated['is_published'] = $request->boolean('is_published');

        $kabar->update($validated);

        return redirect()->route('admin.kabar.index')->with('success', 'Kabar terbaru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kabar = Kabar::findOrFail($id);

        foreach (['foto', 'foto_2', 'foto_3'] as $field) {
            if ($kabar->{$field} && Storage::disk('public')->exists($kabar->{$field})) {
                Storage::disk('public')->delete($kabar->{$field});
            }
        }

        $kabar->delete();

        return redirect()->route('admin.kabar.index')->with('success', 'Kabar berhasil dihapus.');
    }
}
