<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KajianController extends Controller
{
    /**
     * Halaman Publik Kajian (Jadwal, Rekaman, & Rangkuman Kajian)
     */
    public function index(Request $request)
    {
        $activeTab = in_array($request->query('tab'), ['jadwal', 'rekaman', 'rangkuman'], true)
            ? $request->query('tab')
            : 'jadwal';

        if (!Schema::hasTable('kajians')) {
            $jadwalKajians = collect();
            $rekamanKajians = collect();
            $rangkumanKajians = collect();
        } else {
            $jadwalKajians = Kajian::where('is_published', true)
                ->where('jenis', 'jadwal')
                ->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END')
                ->orderBy('tanggal')
                ->latest('id')
                ->get();

            $rekamanKajians = Kajian::where('is_published', true)
                ->where('jenis', 'rekaman')
                ->orderByDesc('tanggal')
                ->latest('id')
                ->get();

            $rangkumanKajians = Kajian::where('is_published', true)
                ->where('jenis', 'rangkuman')
                ->orderByDesc('tanggal')
                ->latest('id')
                ->get();
        }

        return view('islami.kajian', compact(
            'activeTab',
            'jadwalKajians',
            'rekamanKajians',
            'rangkumanKajians'
        ));
    }
}
