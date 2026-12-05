<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            if (!Schema::hasColumn('leaderboards', 'mode_slug')) {
                $table->string('mode_slug', 30)->default('unit-1')->after('player_name');
            }
            if (!Schema::hasColumn('leaderboards', 'mode_label')) {
                $table->string('mode_label', 80)->default('Unit 1')->after('mode_slug');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropColumn(['mode_slug', 'mode_label']);
        });
    }
};