<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kajians')) {
            Schema::create('kajians', function (Blueprint $table) {
                $table->id();
                $table->string('jenis', 30)->default('jadwal'); // jadwal, rekaman, rangkuman
                $table->string('judul');
                $table->string('pemateri')->nullable();
                $table->date('tanggal')->nullable();
                $table->string('waktu', 100)->nullable();
                $table->string('lokasi', 200)->nullable();
                $table->string('link_media', 500)->nullable();
                $table->string('durasi', 50)->nullable();
                $table->longText('rangkuman')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kajians');
    }
};
