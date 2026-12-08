<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events') && !Schema::hasColumn('events', 'quiz_token')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('quiz_token', 30)->nullable()->after('has_quiz');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('events') && Schema::hasColumn('events', 'quiz_token')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('quiz_token');
            });
        }
    }
};
