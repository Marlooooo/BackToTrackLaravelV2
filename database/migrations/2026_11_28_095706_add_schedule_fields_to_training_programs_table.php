<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_programs', function (Blueprint $table) {
            $table->json('schedule_days')->nullable()->after('schedule');
            $table->time('schedule_start')->nullable()->after('schedule_days');
            $table->time('schedule_end')->nullable()->after('schedule_start');
            $table->time('break_start')->nullable()->after('schedule_end');
            $table->time('break_end')->nullable()->after('break_start');
        });

        DB::table('training_programs')->update(['tesda_accredited' => true]);
    }

    public function down(): void
    {
        Schema::table('training_programs', function (Blueprint $table) {
            $table->dropColumn(['schedule_days', 'schedule_start', 'schedule_end', 'break_start', 'break_end']);
        });
    }
};