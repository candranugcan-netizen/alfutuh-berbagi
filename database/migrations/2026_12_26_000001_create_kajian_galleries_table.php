<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kajian_galleries')) {
            Schema::create('kajian_galleries', function (Blueprint $table) {
                $table->id();
                $table->string('foto', 500);
                $table->json('fotos')->nullable();
                $table->date('tanggal');
                $table->string('lokasi', 200)->nullable();
                $table->text('caption')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('kajian_galleries', 'fotos')) {
            Schema::table('kajian_galleries', function (Blueprint $table) {
                $table->json('fotos')->nullable()->after('foto');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kajian_galleries');
    }
};
