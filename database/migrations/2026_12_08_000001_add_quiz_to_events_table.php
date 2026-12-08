<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events') && !Schema::hasColumn('events', 'has_quiz')) {
            Schema::table('events', function (Blueprint $table) {
                $table->boolean('has_quiz')->default(false)->after('is_registration_open');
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
                $table->string('jawaban_benar', 1); // A, B, C, D, E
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

    public function down(): void
    {
        Schema::dropIfExists('event_quiz_attempts');
        Schema::dropIfExists('event_quiz_questions');

        if (Schema::hasTable('events') && Schema::hasColumn('events', 'has_quiz')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('has_quiz');
            });
        }
    }
};
