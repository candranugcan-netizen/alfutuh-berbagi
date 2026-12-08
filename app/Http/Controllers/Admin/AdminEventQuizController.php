<?php

namespace App\Http\Controllers\Admin;

use App\Exports\EventQuizTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\EventQuizImport;
use App\Models\Event;
use App\Models\EventQuizAttempt;
use App\Models\EventQuizQuestion;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class AdminEventQuizController extends Controller
{
    protected function ensureQuizTablesExist(): void
    {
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

    public function index($id)
    {
        $this->ensureQuizTablesExist();

        $event = Event::findOrFail($id);
        if (empty($event->quiz_token)) {
            $event->update(['quiz_token' => strtoupper(Str::random(6))]);
        }

        $questions = EventQuizQuestion::where('event_id', $event->id)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $attempts = EventQuizAttempt::where('event_id', $event->id)
            ->latest()
            ->paginate(20);

        return view('admin.events.quiz', compact('event', 'questions', 'attempts'));
    }

    public function updateToken(Request $request, $id)
    {
        $this->ensureQuizTablesExist();

        $event = Event::findOrFail($id);

        if ($request->boolean('randomize')) {
            $token = strtoupper(Str::random(6));
        } else {
            $validated = $request->validate([
                'quiz_token' => 'required|string|min:3|max:30|alpha_num',
            ], [
                'quiz_token.required' => 'Token quiz wajib diisi.',
                'quiz_token.min' => 'Token quiz minimal 3 karakter.',
                'quiz_token.alpha_num' => 'Token quiz hanya boleh berisi huruf dan angka tanpa spasi.',
            ]);
            $token = strtoupper(trim($validated['quiz_token']));
        }

        $event->update(['quiz_token' => $token]);

        return redirect()->route('admin.events.quiz', $event->id)
            ->with('success', "Token quiz berhasil diperbarui menjadi: {$token}");
    }

    public function store(Request $request, $id)
    {
        $this->ensureQuizTablesExist();

        $event = Event::findOrFail($id);
        $validated = $this->validateQuestion($request);

        if ($validated['jawaban_benar'] === 'E' && empty(trim((string) ($validated['pilihan_e'] ?? '')))) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jika jawaban benar adalah E, Pilihan E wajib diisi.');
        }

        $nextOrder = (int) EventQuizQuestion::where('event_id', $event->id)->max('urutan') + 1;

        EventQuizQuestion::create([
            'event_id' => $event->id,
            'pertanyaan' => trim($validated['pertanyaan']),
            'pilihan_a' => trim($validated['pilihan_a']),
            'pilihan_b' => trim($validated['pilihan_b']),
            'pilihan_c' => trim($validated['pilihan_c']),
            'pilihan_d' => trim($validated['pilihan_d']),
            'pilihan_e' => filled($validated['pilihan_e'] ?? null) ? trim($validated['pilihan_e']) : null,
            'jawaban_benar' => strtoupper($validated['jawaban_benar']),
            'urutan' => $nextOrder,
        ]);

        return redirect()->route('admin.events.quiz', $event->id)
            ->with('success', 'Soal quiz berhasil ditambahkan!');
    }

    public function update(Request $request, $questionId)
    {
        $this->ensureQuizTablesExist();

        $question = EventQuizQuestion::findOrFail($questionId);
        $validated = $this->validateQuestion($request);

        if ($validated['jawaban_benar'] === 'E' && empty(trim((string) ($validated['pilihan_e'] ?? '')))) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jika jawaban benar adalah E, Pilihan E wajib diisi.');
        }

        $question->update([
            'pertanyaan' => trim($validated['pertanyaan']),
            'pilihan_a' => trim($validated['pilihan_a']),
            'pilihan_b' => trim($validated['pilihan_b']),
            'pilihan_c' => trim($validated['pilihan_c']),
            'pilihan_d' => trim($validated['pilihan_d']),
            'pilihan_e' => filled($validated['pilihan_e'] ?? null) ? trim($validated['pilihan_e']) : null,
            'jawaban_benar' => strtoupper($validated['jawaban_benar']),
        ]);

        return redirect()->route('admin.events.quiz', $question->event_id)
            ->with('success', 'Soal quiz berhasil diperbarui!');
    }

    public function destroy($questionId)
    {
        $this->ensureQuizTablesExist();

        $question = EventQuizQuestion::findOrFail($questionId);
        $eventId = $question->event_id;
        $question->delete();

        return redirect()->route('admin.events.quiz', $eventId)
            ->with('success', 'Soal quiz berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        return Excel::download(new EventQuizTemplateExport(), 'Template_Quiz_Event_Al_Futuh.xlsx');
    }

    public function import(Request $request, $id)
    {
        $this->ensureQuizTablesExist();

        $event = Event::findOrFail($id);

        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file_excel.required' => 'Silakan pilih file Excel (.xlsx, .xls, atau .csv) terlebih dahulu.',
            'file_excel.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv.',
        ]);

        $startingOrder = (int) EventQuizQuestion::where('event_id', $event->id)->max('urutan') + 1;
        $import = new EventQuizImport($event->id, $startingOrder);

        Excel::import($import, $request->file('file_excel'));

        if ($import->importedCount === 0) {
            return redirect()->route('admin.events.quiz', $event->id)
                ->with('error', 'Tidak ada soal valid yang berhasil diimpor. Pastikan format kolom sesuai template.');
        }

        $msg = "{$import->importedCount} soal quiz berhasil diimpor!";
        if ($import->skippedCount > 0) {
            $msg .= " ({$import->skippedCount} baris dilewati karena tidak lengkap.)";
        }

        return redirect()->route('admin.events.quiz', $event->id)->with('success', $msg);
    }

    protected function validateQuestion(Request $request): array
    {
        return $request->validate([
            'pertanyaan' => 'required|string|max:2000',
            'pilihan_a' => 'required|string|max:500',
            'pilihan_b' => 'required|string|max:500',
            'pilihan_c' => 'required|string|max:500',
            'pilihan_d' => 'required|string|max:500',
            'pilihan_e' => 'nullable|string|max:500',
            'jawaban_benar' => 'required|in:A,B,C,D,E,a,b,c,d,e',
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'pilihan_a.required' => 'Pilihan A wajib diisi.',
            'pilihan_b.required' => 'Pilihan B wajib diisi.',
            'pilihan_c.required' => 'Pilihan C wajib diisi.',
            'pilihan_d.required' => 'Pilihan D wajib diisi.',
            'jawaban_benar.required' => 'Jawaban benar wajib dipilih.',
        ]);
    }
}
