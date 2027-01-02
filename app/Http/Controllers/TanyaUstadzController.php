<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTanyaUstadzRequest;
use App\Models\TanyaUstadzCategory;
use App\Models\TanyaUstadzQuestion;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TanyaUstadzController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategorySlug = trim((string) $request->query('kategori', ''));
        $sort = $request->query('urut') === 'populer' ? 'populer' : 'terbaru';

        if (!Schema::hasTable('tanya_ustadz_categories') || !Schema::hasTable('tanya_ustadz_questions')) {
            $categories = collect();
            $questions = new LengthAwarePaginator([], 0, 10, 1, ['path' => $request->url()]);
            $totalPublished = 0;

            return view('islami.tanya-ustadz.index', compact(
                'categories',
                'questions',
                'search',
                'selectedCategorySlug',
                'sort',
                'totalPublished'
            ));
        }

        $categories = TanyaUstadzCategory::withCount([
            'questions as published_count' => fn ($q) => $q->published(),
        ])
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        $totalPublished = TanyaUstadzQuestion::published()->count();

        $query = TanyaUstadzQuestion::query()
            ->with('category')
            ->published();

        if ($selectedCategorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $selectedCategorySlug));
        }

        if ($search !== '') {
            $query->search($search);
        }

        if ($sort === 'populer') {
            $query->orderByDesc('views_count')->orderByDesc('answered_at')->orderByDesc('id');
        } else {
            $query->orderByDesc('answered_at')->orderByDesc('id');
        }

        $questions = $query->paginate(10)->withQueryString();

        return view('islami.tanya-ustadz.index', compact(
            'categories',
            'questions',
            'search',
            'selectedCategorySlug',
            'sort',
            'totalPublished'
        ));
    }

    public function show(Request $request, string $slug)
    {
        abort_unless(Schema::hasTable('tanya_ustadz_questions'), 404);

        $question = TanyaUstadzQuestion::query()
            ->with('category')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $sessionKey = 'tanya_ustadz_viewed_' . $question->id;
        if (!$request->session()->has($sessionKey)) {
            $question->increment('views_count');
            $request->session()->put($sessionKey, true);
        }

        if (
            auth()->check()
            && (int) $question->user_id === (int) auth()->id()
            && Schema::hasColumn('tanya_ustadz_questions', 'user_read_at')
            && $question->user_read_at === null
        ) {
            $question->update(['user_read_at' => now()]);
        }

        $relatedQuestions = TanyaUstadzQuestion::query()
            ->with('category')
            ->published()
            ->where('id', '!=', $question->id)
            ->when($question->category_id, fn ($q) => $q->where('category_id', $question->category_id))
            ->orderByDesc('answered_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('islami.tanya-ustadz.show', compact('question', 'relatedQuestions'));
    }

    public function create()
    {
        $categories = Schema::hasTable('tanya_ustadz_categories')
            ? TanyaUstadzCategory::orderBy('urutan')->orderBy('nama')->get()
            : collect();

        return view('islami.tanya-ustadz.create', compact('categories'));
    }

    public function store(StoreTanyaUstadzRequest $request)
    {
        $validated = $request->validated();
        $judul = trim($validated['judul']);

        TanyaUstadzQuestion::create([
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'slug' => TanyaUstadzQuestion::generateUniqueSlug($judul),
            'judul' => $judul,
            'pertanyaan' => trim($validated['pertanyaan']),
            'status' => TanyaUstadzQuestion::STATUS_PENDING,
            'is_published' => false,
        ]);

        return redirect()
            ->route('islami.tanya-ustadz.my-questions')
            ->with('success', 'Jazakallahu khayran. Pertanyaan Anda telah dikirim dan sedang menunggu proses kurasi oleh admin sebelum dijawab oleh ustadz. Identitas Anda akan selalu dirahasiakan (anonim).');
    }

    public function myQuestions(Request $request)
    {
        if (!Schema::hasTable('tanya_ustadz_questions')) {
            $questions = new LengthAwarePaginator([], 0, 10, 1, ['path' => $request->url()]);
            return view('islami.tanya-ustadz.my-questions', compact('questions'));
        }

        $questions = TanyaUstadzQuestion::query()
            ->with('category')
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->paginate(10);

        return view('islami.tanya-ustadz.my-questions', compact('questions'));
    }

    /**
     * Tandai seluruh notifikasi jawaban Tanya Ustadz milik pengguna sebagai sudah dibaca.
     */
    public function markNotificationsRead(Request $request)
    {
        if (Schema::hasTable('tanya_ustadz_questions') && Schema::hasColumn('tanya_ustadz_questions', 'user_read_at')) {
            TanyaUstadzQuestion::query()
                ->where('user_id', $request->user()->id)
                ->where('status', TanyaUstadzQuestion::STATUS_ANSWERED)
                ->whereNull('user_read_at')
                ->update(['user_read_at' => now()]);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Endpoint JSON untuk rekomendasi otomatis apabila pertanyaan serupa sudah pernah dijawab.
     */
    public function similar(Request $request)
    {
        if (!Schema::hasTable('tanya_ustadz_questions')) {
            return response()->json(['items' => []]);
        }

        $judul = trim((string) $request->query('judul', ''));
        $pertanyaan = trim((string) $request->query('pertanyaan', ''));
        $categoryId = (int) $request->query('category_id', 0);

        $combinedText = trim($judul . ' ' . $pertanyaan);
        if (strlen($combinedText) < 5) {
            return response()->json(['items' => []]);
        }

        $keywords = TanyaUstadzQuestion::extractKeywords($combinedText);
        if (empty($keywords)) {
            return response()->json(['items' => []]);
        }

        $candidates = TanyaUstadzQuestion::query()
            ->with('category:id,nama,slug')
            ->published()
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $kw) {
                    $query->orWhere('judul', 'like', "%{$kw}%")
                          ->orWhere('pertanyaan', 'like', "%{$kw}%")
                          ->orWhere('jawaban', 'like', "%{$kw}%");
                }
            })
            ->select(['id', 'category_id', 'slug', 'judul', 'pertanyaan', 'jawaban', 'ustadz_penjawab', 'answered_at'])
            ->orderByDesc('views_count')
            ->orderByDesc('answered_at')
            ->limit(25)
            ->get();

        $scored = $candidates
            ->map(function (TanyaUstadzQuestion $item) use ($keywords, $categoryId) {
                $titleLower = Str::lower($item->judul);
                $bodyLower = Str::lower($item->pertanyaan . ' ' . strip_tags((string) $item->jawaban));
                $score = 0;

                foreach ($keywords as $kw) {
                    if (str_contains($titleLower, $kw)) {
                        $score += 3;
                    } elseif (str_contains($bodyLower, $kw)) {
                        $score += 1;
                    }
                }

                if ($categoryId > 0 && (int) $item->category_id === $categoryId) {
                    $score += 1;
                }

                return [
                    'score' => $score,
                    'item' => $item,
                ];
            })
            ->filter(fn (array $row) => $row['score'] >= 2)
            ->sortByDesc('score')
            ->take(5)
            ->values()
            ->map(function (array $row) {
                /** @var TanyaUstadzQuestion $item */
                $item = $row['item'];

                return [
                    'id' => $item->id,
                    'judul' => $item->judul,
                    'category' => $item->category?->nama ?? 'Umum',
                    'snippet' => Str::limit(strip_tags((string) $item->jawaban), 120),
                    'ustadz_penjawab' => $item->ustadz_penjawab ?: 'Tim Asatidz Al Futuh',
                    'url' => route('islami.tanya-ustadz.show', $item->slug),
                ];
            })
            ->all();

        return response()->json(['items' => $scored]);
    }
}
