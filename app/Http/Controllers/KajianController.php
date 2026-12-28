<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use App\Models\KajianGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KajianController extends Controller
{
    /**
     * Halaman Publik Kajian (Jadwal Kajian & Galeri Kajian)
     */
    public function index(Request $request)
    {
        $activeTab = in_array($request->query('tab'), ['jadwal', 'galeri'], true)
            ? $request->query('tab')
            : 'jadwal';

        if (!Schema::hasTable('kajians')) {
            $jadwalKajians = collect();
        } else {
            $jadwalKajians = Kajian::where('is_published', true)
                ->where('jenis', 'jadwal')
                ->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END')
                ->orderBy('tanggal')
                ->latest('id')
                ->get();
        }

        if (!Schema::hasTable('kajian_galleries') || !Schema::hasTable('kajian_gallery_photos')) {
            $galeriKajians = collect();
        } else {
            $galeriKajians = KajianGallery::with('photos')
                ->where('is_published', true)
                ->has('photos')
                ->orderByRaw('CASE WHEN foto_at IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('foto_at')
                ->latest('id')
                ->get();
        }

        return view('islami.kajian', compact(
            'activeTab',
            'jadwalKajians',
            'galeriKajians'
        ));
    }
}
