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
                $table->text('caption')->nullable();
                $table->dateTime('foto_at')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('kajian_gallery_photos')) {
            Schema::create('kajian_gallery_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kajian_gallery_id')->constrained('kajian_galleries')->cascadeOnDelete();
                $table->string('path', 500);
                $table->unsignedInteger('urutan')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kajian_gallery_photos');
        Schema::dropIfExists('kajian_galleries');
    }
};
