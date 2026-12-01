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
            $table->enum('status', [
                'Registered',
                'Validated',
                'Referred',
                'Accepted by Maxima',
                'Training Started',
                'Completed',
                'Rejected',
                'Dropped',
                'Withdrawn',
            ])->default('Registered')->change();
        });
    }

    public function down(): void
    {
        DB::table('referrals')->where('status', 'Withdrawn')->update(['status' => 'Rejected']);

        Schema::table('referrals', function (Blueprint $table) {
            $table->enum('status', [
                'Registered',
                'Validated',
                'Referred',
                'Accepted by Maxima',
                'Training Started',
                'Completed',
                'Rejected',
                'Dropped',
            ])->default('Registered')->change();
        });
    }
};