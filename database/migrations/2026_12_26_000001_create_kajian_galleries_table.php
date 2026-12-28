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
        } else {
            Schema::table('kajian_galleries', function (Blueprint $table) {
                if (!Schema::hasColumn('kajian_galleries', 'foto')) {
                    $table->string('foto', 500)->nullable()->after('id');
                }
                if (!Schema::hasColumn('kajian_galleries', 'fotos')) {
                    $table->json('fotos')->nullable();
                }
                if (!Schema::hasColumn('kajian_galleries', 'tanggal')) {
                    $table->date('tanggal')->nullable();
                }
                if (!Schema::hasColumn('kajian_galleries', 'lokasi')) {
                    $table->string('lokasi', 200)->nullable();
                }
                if (!Schema::hasColumn('kajian_galleries', 'caption')) {
                    $table->text('caption')->nullable();
                }
                if (!Schema::hasColumn('kajian_galleries', 'is_published')) {
                    $table->boolean('is_published')->default(true);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kajian_galleries');
    }
};
