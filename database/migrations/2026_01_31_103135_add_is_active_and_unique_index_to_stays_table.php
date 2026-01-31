<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stays', function (Blueprint $table) {
            if (!Schema::hasColumn('stays', 'is_active')) {
                $table->unsignedTinyInteger('is_active')
                    ->storedAs('CASE WHEN ended_at IS NULL THEN 1 ELSE 0 END')
                    ->after('ended_at');
            }
        });

        Schema::table('stays', function (Blueprint $table) {
            $table->unique(['horse_id', 'is_active'], 'stays_horse_active_unique');
        });
    }

    public function down(): void
    {
        Schema::table('stays', function (Blueprint $table) {
            $table->dropUnique('stays_horse_active_unique');

            if (Schema::hasColumn('stays', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};

