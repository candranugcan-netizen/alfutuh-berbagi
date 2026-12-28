<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUpdateTanyaUstadzRequest;
use App\Models\TanyaUstadzCategory;
use App\Models\TanyaUstadzQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminTanyaUstadzController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->query('tab') === 'kategori' ? 'kategori' : 'pertanyaan';
        $statusFilter = trim((string) $request->query('status', 'all'));
        $categoryFilter = (int) $request->query('category_id', 0);
        $search = trim((string) $request->query('q', ''));

        if (!Schema::hasTable('tanya_ustadz_categories') || !Schema::hasTable('tanya_ustadz_questions')) {
            return view('admin.tanya-ustadz.index', [
                'tableReady' => false,
                'activeTab' => $activeTab,
                'statusFilter' => $statusFilter,
                'categoryFilter' => $categoryFilter,
                'search' => $search,
                'categories' => collect(),
                'questions' => collect(),
                'counts' => [
                    'all' => 0,
                    'pending' => 0,
                    'approved' => 0,
                    'answered' => 0,
                    'rejected' => 0,
                ],
            ]);
        }

        $categories = TanyaUstadzCategory::withCount('questions')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        $counts = [
            'all' => TanyaUstadzQuestion::count(),
            'pending' => TanyaUstadzQuestion::where('status', TanyaUstadzQuestion::STATUS_PENDING)->count(),
            'approved' => TanyaUstadzQuestion::where('status', TanyaUstadzQuestion::STATUS_APPROVED)->count(),
            'answered' => TanyaUstadzQuestion::where('status', TanyaUstadzQuestion::STATUS_ANSWERED)->count(),
            'rejected' => TanyaUstadzQuestion::where('status', TanyaUstadzQuestion::STATUS_REJECTED)->count(),
        ];

        $query = TanyaUstadzQuestion::query()
            ->with(['category', 'user:id,name,email'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 WHEN 'answered' THEN 3 WHEN 'rejected' THEN 4 ELSE 5 END")
            ->latest('id');

        if (in_array($statusFilter, [
            TanyaUstadzQuestion::STATUS_PENDING,
            TanyaUstadzQuestion::STATUS_APPROVED,
            TanyaUstadzQuestion::STATUS_ANSWERED,
            TanyaUstadzQuestion::STATUS_REJECTED,
        ], true)) {
            $query->where('status', $statusFilter);
        }

        if ($categoryFilter > 0) {
            $query->where('category_id', $categoryFilter);
        }

        if ($search !== '') {
            $query->search($search);
        }

        $questions = $query->paginate(12)->withQueryString();

        return view('admin.tanya-ustadz.index', [
            'tableReady' => true,
            'activeTab' => $activeTab,
            'statusFilter' => $statusFilter,
            'categoryFilter' => $categoryFilter,
            'search' => $search,
            'categories' => $categories,
            'questions' => $questions,
            'counts' => $counts,
        ]);
    }

    public function update(AdminUpdateTanyaUstadzRequest $request, $id)
    {
        $question = TanyaUstadzQuestion::findOrFail($id);
        $validated = $request->validated();

        $status = $validated['status'];
        $judul = trim($validated['judul']);
        $jawaban = isset($validated['jawaban']) ? trim($validated['jawaban']) : null;
        if ($jawaban === '') {
            $jawaban = null;
        }

        // Hanya pertanyaan berstatus 'answered' dengan jawaban tidak kosong yang boleh tampil publik
        $canPublish = $status === TanyaUstadzQuestion::STATUS_ANSWERED && $jawaban !== null;
        $isPublished = $canPublish ? $request->boolean('is_published', true) : false;

        $approvedAt = $question->approved_at;
        if (in_array($status, [TanyaUstadzQuestion::STATUS_APPROVED, TanyaUstadzQuestion::STATUS_ANSWERED], true) && !$approvedAt) {
            $approvedAt = now();
        }

        $answeredAt = $question->answered_at;
        $payload = [
            'category_id' => $validated['category_id'],
            'judul' => $judul,
            'slug' => $question->judul !== $judul
                ? TanyaUstadzQuestion::generateUniqueSlug($judul, $question->id)
                : $question->slug,
            'pertanyaan' => trim($validated['pertanyaan']),
            'status' => $status,
            'jawaban' => $jawaban,
            'ustadz_penjawab' => !empty($validated['ustadz_penjawab']) ? trim($validated['ustadz_penjawab']) : null,
            'catatan_admin' => !empty($validated['catatan_admin']) ? trim($validated['catatan_admin']) : null,
            'is_published' => $isPublished,
            'approved_at' => $approvedAt,
        ];

        if ($status === TanyaUstadzQuestion::STATUS_ANSWERED && $jawaban !== null && !$answeredAt) {
            $payload['answered_at'] = now();
            if (Schema::hasColumn('tanya_ustadz_questions', 'user_read_at')) {
                $payload['user_read_at'] = null;
            }
        } elseif ($status !== TanyaUstadzQuestion::STATUS_ANSWERED) {
            $payload['answered_at'] = null;
        }

        $question->update($payload);

        return redirect()
            ->route('admin.tanya-ustadz.index', $request->only(['status', 'category_id', 'q']))
            ->with('success', 'Data pertanyaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $question = TanyaUstadzQuestion::findOrFail($id);
        $question->delete();

        return redirect()
            ->route('admin.tanya-ustadz.index')
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:tanya_ustadz_categories,nama',
            'urutan' => 'nullable|integer|min:0|max:999',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        $nama = trim($validated['nama']);
        $slug = Str::slug($nama);
        $baseSlug = $slug ?: 'kategori';
        $counter = 2;
        while (TanyaUstadzCategory::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        TanyaUstadzCategory::create([
            'nama' => $nama,
            'slug' => $slug,
            'urutan' => (int) ($validated['urutan'] ?? ((int) TanyaUstadzCategory::max('urutan') + 1)),
        ]);

        return redirect()
            ->route('admin.tanya-ustadz.index', ['tab' => 'kategori'])
            ->with('success', 'Kategori Tanya Ustadz berhasil ditambahkan!');
    }

    public function destroyCategory($id)
    {
        $category = TanyaUstadzCategory::findOrFail($id);
        $category->delete();

        return redirect()
            ->route('admin.tanya-ustadz.index', ['tab' => 'kategori'])
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
