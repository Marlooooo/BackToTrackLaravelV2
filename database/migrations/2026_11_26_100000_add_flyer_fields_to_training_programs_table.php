<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_programs', function (Blueprint $table) {
            $table->string('sector')->nullable()->after('name');
            $table->unsignedSmallInteger('duration_days')->nullable()->after('schedule');
            $table->unsignedSmallInteger('duration_hours')->nullable()->after('duration_days');
            $table->string('ctpr_number', 50)->nullable()->after('duration_hours');
            $table->date('date_issued')->nullable()->after('ctpr_number');
            $table->date('valid_until')->nullable()->after('date_issued');
        });
    }

    public function down(): void
    {
        Schema::table('training_programs', function (Blueprint $table) {
            $table->dropColumn([
                'sector',
                'duration_days',
                'duration_hours',
                'ctpr_number',
                'date_issued',
                'valid_until',
            ]);
        });
    }
};