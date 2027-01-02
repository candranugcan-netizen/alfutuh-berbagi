<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tanya_ustadz_questions') && !Schema::hasColumn('tanya_ustadz_questions', 'user_read_at')) {
            Schema::table('tanya_ustadz_questions', function (Blueprint $table) {
                $table->timestamp('user_read_at')->nullable()->after('answered_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tanya_ustadz_questions') && Schema::hasColumn('tanya_ustadz_questions', 'user_read_at')) {
            Schema::table('tanya_ustadz_questions', function (Blueprint $table) {
                $table->dropColumn('user_read_at');
            });
        }
    }
};
