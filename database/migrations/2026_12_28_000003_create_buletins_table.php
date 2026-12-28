<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('buletins')) {
            Schema::create('buletins', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 255);
                $table->string('slug', 255)->unique();
                $table->string('edisi', 100)->nullable();
                $table->string('periode', 20)->default('pekanan')->index();
                $table->date('tanggal_terbit')->index();
                $table->string('penulis', 150)->nullable();
                $table->string('kategori', 100)->nullable()->index();
                $table->text('ringkasan')->nullable();
                $table->longText('konten')->nullable();
                $table->string('cover_image', 500)->nullable();
                $table->string('file_pdf', 500)->nullable();
                $table->string('sumber', 20)->default('upload');
                $table->boolean('is_published')->default(true)->index();
                $table->unsignedBigInteger('views_count')->default(0);
                $table->unsignedBigInteger('downloads_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('buletins');
    }
};
