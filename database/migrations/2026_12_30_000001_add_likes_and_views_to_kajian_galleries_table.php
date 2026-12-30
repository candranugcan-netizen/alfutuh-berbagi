<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kajian_galleries')) {
            Schema::table('kajian_galleries', function (Blueprint $table) {
                if (!Schema::hasColumn('kajian_galleries', 'likes_count')) {
                    $table->unsignedBigInteger('likes_count')->default(0)->after('is_published');
                }
                if (!Schema::hasColumn('kajian_galleries', 'views_count')) {
                    $table->unsignedBigInteger('views_count')->default(0)->after('likes_count');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kajian_galleries')) {
            Schema::table('kajian_galleries', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('kajian_galleries', 'likes_count')) {
                    $columnsToDrop[] = 'likes_count';
                }
                if (Schema::hasColumn('kajian_galleries', 'views_count')) {
                    $columnsToDrop[] = 'views_count';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }
    }
};
