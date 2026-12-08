<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventQuizAttempt;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Halaman Daftar Event Publik (Event Akan Datang & Sudah Berlangsung)
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        if (!Schema::hasTable('events')) {
            $upcomingEvents = collect();
            $pastEvents = collect();
        } else {
            $today = now()->toDateString();

            $withCounts = Schema::hasTable('event_quiz_questions')
                ? ['registrations', 'quizQuestions']
                : ['registrations'];

            $baseQuery = Event::withCount($withCounts)
                ->where('is_published', true)
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('judul', 'like', "%{$search}%")
                            ->orWhere('pemateri', 'like', "%{$search}%")
                            ->orWhere('lokasi', 'like', "%{$search}%");
                    });
                });

            $upcomingEvents = (clone $baseQuery)
                ->where(function ($q) use ($today) {
                    $q->whereNull('tanggal')
                      ->orWhereDate('tanggal', '>=', $today);
                })
                ->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END')
                ->orderBy('tanggal')
                ->latest('id')
                ->get();

            $pastEvents = (clone $baseQuery)
                ->whereNotNull('tanggal')
                ->whereDate('tanggal', '<', $today)
                ->orderByDesc('tanggal')
                ->latest('id')
                ->get();
        }

        return view('events.index', compact('upcomingEvents', 'pastEvents', 'search'));
    }

    /**
     * Halaman Info Lengkap Event (Tanpa Form Pendaftaran)
     */
    public function show(string $slug)
    {
        if (!Schema::hasTable('events')) {
            abort(404);
        }

        $withCounts = Schema::hasTable('event_quiz_questions')
            ? ['registrations', 'quizQuestions']
            : ['registrations'];

        $event = Event::with('sponsors')
            ->withCount($withCounts)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('events.register', [
            'event' => $event,
            'infoOnly' => true,
        ]);
    }

    /**
     * Halaman Pendaftaran Event (dengan Sponsor, Info Lengkap, & Form)
     */
    public function register(string $slug)
    {
        if (!Schema::hasTable('events')) {
            abort(404);
        }

        $withCounts = Schema::hasTable('event_quiz_questions')
            ? ['registrations', 'quizQuestions']
            : ['registrations'];

        $event = Event::with('sponsors')
            ->withCount($withCounts)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!$event->is_registration_open) {
            return redirect()->route('events.show', $event->slug);
        }

        return view('events.register', [
            'event' => $event,
            'infoOnly' => false,
        ]);
    }

    /**
     * Simpan Pendaftaran Event User
     */
    public function storeRegistration(Request $request, string $slug)
    {
        if (!Schema::hasTable('events')) {
            abort(404);
        }

        $event = Event::withCount('registrations')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!$event->is_registration_open) {
            return redirect()->route('events.index')
                ->with('info', 'Pendaftaran untuk event ini sedang ditutup.');
        }

        if ($event->is_registration_expired) {
            return redirect()->back()
                ->with('error', 'Maaf, batas waktu pendaftaran untuk event ini sudah berakhir.');
        }

        if ($event->is_quota_full) {
            return redirect()->back()
                ->with('error', 'Maaf, kuota pendaftaran untuk event ini sudah penuh.');
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $kode = 'EVT-' . strtoupper(Str::random(6));
        while (EventRegistration::where('kode_pendaftaran', $kode)->exists()) {
            $kode = 'EVT-' . strtoupper(Str::random(6));
        }

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'kode_pendaftaran' => $kode,
            'nama_lengkap' => trim($validated['nama_lengkap']),
            'no_hp' => trim($validated['no_hp']),
            'alamat' => trim($validated['alamat']),
        ]);

        return redirect()->route('events.register', $event->slug)
            ->with('registration_success', [
                'kode' => $registration->kode_pendaftaran,
                'nama_lengkap' => $registration->nama_lengkap,
                'no_hp' => $registration->no_hp,
                'alamat' => $registration->alamat,
            ]);
    }

    /**
     * Halaman Quiz Event Publik (Tertutup dengan Token)
     */
    public function quiz(string $slug)
    {
        if (!Schema::hasTable('events') || !Schema::hasTable('event_quiz_questions')) {
            abort(404);
        }

        $event = Event::with('quizQuestions')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!$event->has_quiz || $event->quizQuestions->isEmpty()) {
            return redirect()->route('events.show', $event->slug)
                ->with('info', 'Quiz untuk event ini belum tersedia.');
        }

        $requiredToken = strtoupper(trim((string) ($event->quiz_token ?? '')));
        $sessionToken = strtoupper(trim((string) session("quiz_unlocked_{$event->id}", '')));
        $isLocked = $requiredToken !== '' && $sessionToken !== $requiredToken;

        return view('events.quiz', compact('event', 'isLocked'));
    }

    /**
     * Verifikasi Token Akses Quiz Event
     */
    public function verifyQuizToken(Request $request, string $slug)
    {
        if (!Schema::hasTable('events')) {
            abort(404);
        }

        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $validated = $request->validate([
            'token' => 'required|string|max:30',
        ], [
            'token.required' => 'Token quiz wajib diisi.',
        ]);

        $requiredToken = strtoupper(trim((string) ($event->quiz_token ?? '')));
        $inputToken = strtoupper(trim($validated['token']));

        if ($requiredToken !== '' && $inputToken !== $requiredToken) {
            return redirect()->route('events.quiz', $event->slug)
                ->withInput()
                ->with('token_error', 'Token quiz tidak sesuai. Silakan periksa kembali token dari panitia/admin.');
        }

        session(["quiz_unlocked_{$event->id}" => $requiredToken]);

        return redirect()->route('events.quiz', $event->slug);
    }

    /**
     * Proses Submit Jawaban Quiz Event
     */
    public function submitQuiz(Request $request, string $slug)
    {
        if (!Schema::hasTable('events') || !Schema::hasTable('event_quiz_questions')) {
            abort(404);
        }

        $event = Event::with('quizQuestions')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!$event->has_quiz || $event->quizQuestions->isEmpty()) {
            return redirect()->route('events.show', $event->slug)
                ->with('info', 'Quiz untuk event ini belum tersedia.');
        }

        $requiredToken = strtoupper(trim((string) ($event->quiz_token ?? '')));
        $sessionToken = strtoupper(trim((string) session("quiz_unlocked_{$event->id}", '')));
        if ($requiredToken !== '' && $sessionToken !== $requiredToken) {
            return redirect()->route('events.quiz', $event->slug)
                ->with('token_error', 'Sesi token tidak valid. Silakan masukkan token quiz terlebih dahulu.');
        }

        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:150',
            'no_hp' => 'nullable|string|max:30',
            'answers' => 'required|array',
        ], [
            'nama_peserta.required' => 'Nama peserta wajib diisi.',
            'answers.required' => 'Silakan jawab pertanyaan quiz terlebih dahulu.',
        ]);

        $questions = $event->quizQuestions;
        $totalSoal = $questions->count();
        $jumlahBenar = 0;
        $submitted = $validated['answers'];
        $detail = [];

        foreach ($questions as $q) {
            $userAns = strtoupper(trim((string) ($submitted[$q->id] ?? '')));
            $isCorrect = $userAns === strtoupper($q->jawaban_benar);
            if ($isCorrect) {
                $jumlahBenar++;
            }
            $detail[$q->id] = [
                'jawaban' => $userAns,
                'benar' => $isCorrect,
            ];
        }

        $skor = $totalSoal > 0 ? (int) round(($jumlahBenar / $totalSoal) * 100) : 0;

        if (Schema::hasTable('event_quiz_attempts')) {
            EventQuizAttempt::create([
                'event_id' => $event->id,
                'nama_peserta' => trim($validated['nama_peserta']),
                'no_hp' => filled($validated['no_hp'] ?? null) ? trim($validated['no_hp']) : null,
                'total_soal' => $totalSoal,
                'jumlah_benar' => $jumlahBenar,
                'skor' => $skor,
                'jawaban_json' => $detail,
            ]);
        }

        return redirect()->route('events.quiz', $event->slug)
            ->with('quiz_result', [
                'nama_peserta' => trim($validated['nama_peserta']),
                'total_soal' => $totalSoal,
                'jumlah_benar' => $jumlahBenar,
                'skor' => $skor,
            ]);
    }
}
