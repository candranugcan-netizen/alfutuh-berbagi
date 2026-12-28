<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kabars') && !Schema::hasColumn('kabars', 'views_count')) {
            Schema::table('kabars', function (Blueprint $table) {
                $table->unsignedBigInteger('views_count')->default(0)->after('is_published');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kabars') && Schema::hasColumn('kabars', 'views_count')) {
            Schema::table('kabars', function (Blueprint $table) {
                $table->dropColumn('views_count');
            });
        }
    }
};
