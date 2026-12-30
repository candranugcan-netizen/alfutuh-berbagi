<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use App\Models\KajianGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KajianController extends Controller
{
    /**
     * Halaman Utama Kajian: Slide 5 Kajian Terbaru + Galeri Kajian
     */
    public function index()
    {
        if (!Schema::hasTable('kajians')) {
            $latestKajians = collect();
            $totalJadwalCount = 0;
        } else {
            $baseQuery = Kajian::where('is_published', true)->where('jenis', 'jadwal');
            $totalJadwalCount = (clone $baseQuery)->count();
            $latestKajians = (clone $baseQuery)
                ->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('tanggal')
                ->latest('id')
                ->take(5)
                ->get();
        }

        if (!Schema::hasTable('kajian_galleries')) {
            $galleryItems = [];
            $hasMoreGalleries = false;
            $totalGalleryCount = 0;
        } else {
            $paginator = KajianGallery::where('is_published', true)
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->paginate(9);

            $galleryItems = $paginator->getCollection()->map(fn (KajianGallery $item) => $this->formatGalleryItem($item))->values()->all();
            $hasMoreGalleries = $paginator->hasMorePages();
            $totalGalleryCount = $paginator->total();
        }

        return view('islami.kajian', compact(
            'latestKajians',
            'totalJadwalCount',
            'galleryItems',
            'hasMoreGalleries',
            'totalGalleryCount'
        ));
    }

    /**
     * Halaman Daftar Lengkap Jadwal Kajian
     */
    public function jadwal(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        if (!Schema::hasTable('kajians')) {
            $jadwalKajians = collect();
        } else {
            $query = Kajian::where('is_published', true)
                ->where('jenis', 'jadwal')
                ->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('tanggal')
                ->latest('id');

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('pemateri', 'like', "%{$search}%")
                      ->orWhere('lokasi', 'like', "%{$search}%");
                });
            }

            $jadwalKajians = $query->paginate(12)->withQueryString();
        }

        return view('islami.kajian-jadwal', compact('jadwalKajians', 'search'));
    }

    /**
     * Feed JSON Galeri Kajian untuk Muat Bertahap saat Scroll
     */
    public function galleryFeed(Request $request)
    {
        if (!Schema::hasTable('kajian_galleries')) {
            return response()->json([
                'items' => [],
                'has_more' => false,
                'next_page' => null,
            ]);
        }

        $paginator = KajianGallery::where('is_published', true)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(9);

        return response()->json([
            'items' => $paginator->getCollection()->map(fn (KajianGallery $item) => $this->formatGalleryItem($item))->values(),
            'has_more' => $paginator->hasMorePages(),
            'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
        ]);
    }

    /**
     * Catat penambahan jumlah tayangan (view) pada satu postingan galeri (1x per sesi).
     */
    public function incrementGalleryView(Request $request, int $id)
    {
        if (!Schema::hasTable('kajian_galleries') || !Schema::hasColumn('kajian_galleries', 'views_count')) {
            return response()->json(['views_count' => 0]);
        }

        $item = KajianGallery::where('is_published', true)->findOrFail($id);

        $viewedIds = $request->session()->get('kajian_gallery_views', []);
        if (!in_array($item->id, $viewedIds, true)) {
            $item->increment('views_count');
            $viewedIds[] = $item->id;
            $request->session()->put('kajian_gallery_views', $viewedIds);
            $item->refresh();
        }

        return response()->json([
            'id' => $item->id,
            'views_count' => (int) $item->views_count,
        ]);
    }

    /**
     * Toggle suka (love/like) pada satu postingan galeri.
     */
    public function toggleGalleryLike(Request $request, int $id)
    {
        if (!Schema::hasTable('kajian_galleries') || !Schema::hasColumn('kajian_galleries', 'likes_count')) {
            return response()->json(['liked' => false, 'likes_count' => 0]);
        }

        $item = KajianGallery::where('is_published', true)->findOrFail($id);

        $likedIds = $request->session()->get('kajian_gallery_likes', []);
        $isLiked = in_array($item->id, $likedIds, true);

        if ($isLiked) {
            if ((int) $item->likes_count > 0) {
                $item->decrement('likes_count');
            }
            $likedIds = array_values(array_diff($likedIds, [$item->id]));
            $newLiked = false;
        } else {
            $item->increment('likes_count');
            $likedIds[] = $item->id;
            $newLiked = true;
        }

        $request->session()->put('kajian_gallery_likes', $likedIds);
        $item->refresh();

        return response()->json([
            'id' => $item->id,
            'liked' => $newLiked,
            'likes_count' => (int) $item->likes_count,
        ]);
    }

    private function formatGalleryItem(KajianGallery $item): array
    {
        $fotos = $item->all_foto_urls;
        $hasLikesCol = Schema::hasColumn('kajian_galleries', 'likes_count');
        $hasViewsCol = Schema::hasColumn('kajian_galleries', 'views_count');
        $likedIds = session()->get('kajian_gallery_likes', []);

        return [
            'id' => $item->id,
            'cover_url' => $fotos[0] ?? $item->foto_url,
            'fotos' => $fotos,
            'photo_count' => count($fotos),
            'tanggal' => $item->tanggal ? $item->tanggal->translatedFormat('d M Y') : '',
            'tahun' => $item->tanggal ? (string) $item->tanggal->year : 'Lainnya',
            'lokasi' => $item->lokasi ?: '',
            'caption' => $item->caption ?: '',
            'likes_count' => $hasLikesCol ? (int) $item->likes_count : 0,
            'views_count' => $hasViewsCol ? (int) $item->views_count : 0,
            'liked' => in_array($item->id, $likedIds, true),
        ];
    }
}
