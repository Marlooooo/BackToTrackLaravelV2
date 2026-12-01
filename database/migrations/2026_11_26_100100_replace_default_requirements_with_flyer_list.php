<?php

use App\Models\Referral;
use App\Models\ReferralDocument;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD = [
        'Valid ID',
        'Birth certificate',
        'Barangay certificate',
        'Recent ID photos',
        'Medical certificate',
    ];

    private const NEW = [
        '1 photocopy of Form 137 / TOR',
        'PSA birth certificate',
        'National ID',
        '4 pcs 1x1 and passport size pictures with white background',
    ];

    public function up(): void
    {
        DB::transaction(function () {
            $accepted = DB::table('referrals')
                ->where('status', 'Accepted by Maxima')
                ->pluck('id');

            // Pending old checklist items
            DB::table('referral_documents')
                ->whereIn('referral_id', $accepted)
                ->where('status', 'pending')
                ->whereIn('name', self::OLD)
                ->delete();

            DB::table('default_requirements')->whereIn('name', self::OLD)->delete();

            $now = now();
            foreach (self::NEW as $name) {
                DB::table('default_requirements')->insertOrIgnore([
                    'name' => $name,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        // New items as pending for Accepted OSY
        ReferralDocument::ensureFor(
            Referral::where('status', 'Accepted by Maxima')->get()
        );
    }

    public function down(): void
    {
        DB::table('default_requirements')->whereIn('name', self::NEW)->delete();

        $now = now();
        foreach (self::OLD as $name) {
            DB::table('default_requirements')->insertOrIgnore([
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
};