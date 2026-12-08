<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\EventSponsor;
use App\Services\ImageOptimizer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminEventController extends Controller
{
    protected function ensureTablesExist(): void
    {
        if (!Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->string('poster', 500)->nullable();
                $table->string('pemateri')->nullable();
                $table->date('tanggal')->nullable();
                $table->string('waktu', 100)->nullable();
                $table->string('lokasi', 200)->nullable();
                $table->longText('deskripsi')->nullable();
                $table->unsignedInteger('kuota')->nullable();
                $table->boolean('is_registration_open')->default(false);
                $table->dateTime('registration_closed_at')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('events', 'registration_closed_at')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dateTime('registration_closed_at')->nullable()->after('is_registration_open');
            });
        }

        if (Schema::hasTable('events') && !Schema::hasColumn('events', 'has_quiz')) {
            Schema::table('events', function (Blueprint $table) {
                $table->boolean('has_quiz')->default(false)->after('is_registration_open');
            });
        }

        if (Schema::hasTable('events') && !Schema::hasColumn('events', 'quiz_token')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('quiz_token', 30)->nullable()->after('has_quiz');
            });
        }

        if (!Schema::hasTable('event_sponsors')) {
            Schema::create('event_sponsors', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->string('nama');
                $table->string('logo', 500)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('event_registrations')) {
            Schema::create('event_registrations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->string('kode_pendaftaran', 30)->unique();
                $table->string('nama_lengkap');
                $table->string('no_hp', 30);
                $table->text('alamat');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('event_quiz_questions')) {
            Schema::create('event_quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->text('pertanyaan');
                $table->string('pilihan_a', 500);
                $table->string('pilihan_b', 500);
                $table->string('pilihan_c', 500);
                $table->string('pilihan_d', 500);
                $table->string('pilihan_e', 500)->nullable();
                $table->string('jawaban_benar', 1);
                $table->unsignedInteger('urutan')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('event_quiz_attempts')) {
            Schema::create('event_quiz_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->string('nama_peserta', 150);
                $table->string('no_hp', 30)->nullable();
                $table->unsignedInteger('total_soal');
                $table->unsignedInteger('jumlah_benar');
                $table->unsignedInteger('skor');
                $table->json('jawaban_json')->nullable();
                $table->timestamps();
            });
        }
    }

    protected function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'event';
        $slug = $base;
        $counter = 2;

        while (
            Event::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    public function index(Request $request)
    {
        $this->ensureTablesExist();

        $query = Event::with('sponsors')
            ->withCount(['registrations', 'quizQuestions'])
            ->latest('tanggal')
            ->latest('id');

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pemateri', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $events = $query->paginate(12)->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function store(Request $request)
    {
        $this->ensureTablesExist();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'pemateri' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'waktu' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:200',
            'deskripsi' => 'nullable|string',
            'kuota' => 'nullable|integer|min:1',
            'is_registration_open' => 'nullable|boolean',
            'has_quiz' => 'nullable|boolean',
            'registration_closed_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
            'sponsors' => 'nullable|array',
            'sponsors.*.nama' => 'nullable|string|max:150',
            'sponsors.*.logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ], [
            'judul.required' => 'Judul event wajib diisi.',
            'poster.image' => 'Poster harus berupa gambar (JPG, PNG, atau WebP).',
            'poster.max' => 'Ukuran poster maksimal 5 MB.',
        ]);

        $posterPath = $request->hasFile('poster')
            ? ImageOptimizer::storeAsWebp($request->file('poster'), 'event-posters')
            : null;

        $event = Event::create([
            'judul' => trim($validated['judul']),
            'slug' => $this->generateUniqueSlug($validated['judul']),
            'poster' => $posterPath,
            'pemateri' => $validated['pemateri'] ?? null,
            'tanggal' => $validated['tanggal'] ?? null,
            'waktu' => $validated['waktu'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kuota' => $validated['kuota'] ?? null,
            'is_registration_open' => $request->boolean('is_registration_open'),
            'has_quiz' => $request->boolean('has_quiz'),
            'quiz_token' => $request->boolean('has_quiz') ? strtoupper(Str::random(6)) : null,
            'registration_closed_at' => $validated['registration_closed_at'] ?? null,
            'is_published' => $request->boolean('is_published', true),
        ]);

        $this->saveSponsorsFromRequest($request, $event);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $this->ensureTablesExist();

        $event = Event::with('sponsors')->findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'pemateri' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'waktu' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:200',
            'deskripsi' => 'nullable|string',
            'kuota' => 'nullable|integer|min:1',
            'is_registration_open' => 'nullable|boolean',
            'has_quiz' => 'nullable|boolean',
            'registration_closed_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
            'delete_sponsors' => 'nullable|array',
            'delete_sponsors.*' => 'integer',
            'sponsors' => 'nullable|array',
            'sponsors.*.nama' => 'nullable|string|max:150',
            'sponsors.*.logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $posterPath = $event->poster;
        if ($request->hasFile('poster')) {
            if ($posterPath) {
                Storage::disk('public')->delete($posterPath);
            }
            $posterPath = ImageOptimizer::storeAsWebp($request->file('poster'), 'event-posters');
        }

        $event->update([
            'judul' => trim($validated['judul']),
            'slug' => $this->generateUniqueSlug($validated['judul'], $event->id),
            'poster' => $posterPath,
            'pemateri' => $validated['pemateri'] ?? null,
            'tanggal' => $validated['tanggal'] ?? null,
            'waktu' => $validated['waktu'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kuota' => $validated['kuota'] ?? null,
            'is_registration_open' => $request->boolean('is_registration_open'),
            'has_quiz' => $request->boolean('has_quiz'),
            'quiz_token' => $request->boolean('has_quiz') ? strtoupper(Str::random(6)) : null,
            'registration_closed_at' => $validated['registration_closed_at'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        // Hapus sponsor yang ditandai hapus
        $deleteIds = $request->input('delete_sponsors', []);
        if (!empty($deleteIds)) {
            $toDelete = EventSponsor::where('event_id', $event->id)->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $sp) {
                if ($sp->logo) {
                    Storage::disk('public')->delete($sp->logo);
                }
                $sp->delete();
            }
        }

        $this->saveSponsorsFromRequest($request, $event);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui!');
    }

    public function toggleRegistration($id)
    {
        $this->ensureTablesExist();

        $event = Event::findOrFail($id);
        $event->update(['is_registration_open' => !$event->is_registration_open]);

        return redirect()->back()->with(
            'success',
            $event->is_registration_open
                ? 'Tombol pendaftaran event diaktifkan.'
                : 'Tombol pendaftaran event dinonaktifkan.'
        );
    }

    public function registrations($id)
    {
        $this->ensureTablesExist();

        $event = Event::with('sponsors')->findOrFail($id);
        $registrations = EventRegistration::where('event_id', $event->id)
            ->latest()
            ->paginate(25);

        return view('admin.events.registrations', compact('event', 'registrations'));
    }

    public function destroyRegistration($id)
    {
        $this->ensureTablesExist();

        $reg = EventRegistration::findOrFail($id);
        $reg->delete();

        return redirect()->back()->with('success', 'Data pendaftar berhasil dihapus.');
    }

    public function destroy($id)
    {
        $this->ensureTablesExist();

        $event = Event::with('sponsors')->findOrFail($id);

        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }
        foreach ($event->sponsors as $sp) {
            if ($sp->logo) {
                Storage::disk('public')->delete($sp->logo);
            }
        }

        $event->delete();

        return redirect()->back()->with('success', 'Event berhasil dihapus.');
    }

    protected function saveSponsorsFromRequest(Request $request, Event $event): void
    {
        $sponsorsInput = $request->input('sponsors', []);
        if (!is_array($sponsorsInput)) {
            return;
        }

        foreach ($sponsorsInput as $idx => $spData) {
            $nama = trim((string) ($spData['nama'] ?? ''));
            $hasLogo = $request->hasFile("sponsors.{$idx}.logo");

            if ($nama === '' && !$hasLogo) {
                continue;
            }

            $logoPath = $hasLogo
                ? ImageOptimizer::storeAsWebp($request->file("sponsors.{$idx}.logo"), 'event-sponsors', 600, 82)
                : null;

            EventSponsor::create([
                'event_id' => $event->id,
                'nama' => $nama !== '' ? $nama : 'Sponsor Kajian',
                'logo' => $logoPath,
            ]);
        }
    }
}
