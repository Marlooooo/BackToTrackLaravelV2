<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            $table->unsignedSmallInteger('snapshot_duration_days')->nullable();
            $table->unsignedSmallInteger('snapshot_duration_hours')->nullable();
            $table->string('snapshot_schedule')->nullable();
            $table->json('snapshot_schedule_days')->nullable();
        });

        $rows = DB::table('referrals')
            ->join('training_programs', 'training_programs.id', '=', 'referrals.training_program_id')
            ->whereIn('referrals.status', ['Training Started', 'Completed', 'Dropped'])
            ->get([
                'referrals.id as referral_id',
                'training_programs.duration_days',
                'training_programs.duration_hours',
                'training_programs.schedule',
                'training_programs.schedule_days',
            ]);

        foreach ($rows as $row) {
            DB::table('referrals')->where('id', $row->referral_id)->update([
                'snapshot_duration_days'  => $row->duration_days,
                'snapshot_duration_hours' => $row->duration_hours,
                'snapshot_schedule'       => $row->schedule,
                'snapshot_schedule_days'  => $row->schedule_days ?? '[]',
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            $table->dropColumn([
                'snapshot_duration_days',
                'snapshot_duration_hours',
                'snapshot_schedule',
                'snapshot_schedule_days',
            ]);
        });
    }
};