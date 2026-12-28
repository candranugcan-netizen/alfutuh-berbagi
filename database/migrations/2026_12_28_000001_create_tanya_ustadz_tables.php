<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tanya_ustadz_categories')) {
            Schema::create('tanya_ustadz_categories', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('slug', 120)->unique();
                $table->integer('urutan')->default(0);
                $table->timestamps();
            });

            $now = now();
            $defaults = [
                ['nama' => 'Aqidah', 'slug' => 'aqidah', 'urutan' => 1],
                ['nama' => 'Fiqih Ibadah', 'slug' => 'fiqih-ibadah', 'urutan' => 2],
                ['nama' => 'Muamalah', 'slug' => 'muamalah', 'urutan' => 3],
                ['nama' => 'Keluarga & Pernikahan', 'slug' => 'keluarga-pernikahan', 'urutan' => 4],
                ['nama' => 'Akhlak & Tazkiyatun Nafs', 'slug' => 'akhlak-tazkiyatun-nafs', 'urutan' => 5],
                ['nama' => "Al-Qur'an & Hadits", 'slug' => 'al-quran-hadits', 'urutan' => 6],
                ['nama' => 'Kontemporer', 'slug' => 'kontemporer', 'urutan' => 7],
                ['nama' => 'Lainnya', 'slug' => 'lainnya', 'urutan' => 8],
            ];

            foreach ($defaults as $cat) {
                DB::table('tanya_ustadz_categories')->insert([
                    'nama' => $cat['nama'],
                    'slug' => $cat['slug'],
                    'urutan' => $cat['urutan'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        if (!Schema::hasTable('tanya_ustadz_questions')) {
            Schema::create('tanya_ustadz_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('category_id')->nullable()->constrained('tanya_ustadz_categories')->nullOnDelete();
                $table->string('slug', 255)->unique();
                $table->string('judul', 255);
                $table->text('pertanyaan');
                $table->longText('jawaban')->nullable();
                $table->string('ustadz_penjawab', 150)->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->boolean('is_published')->default(false)->index();
                $table->text('catatan_admin')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('answered_at')->nullable();
                $table->unsignedBigInteger('views_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tanya_ustadz_questions');
        Schema::dropIfExists('tanya_ustadz_categories');
    }
};
