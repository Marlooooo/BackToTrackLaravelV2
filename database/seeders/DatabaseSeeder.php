<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,            // 1st: creates SK + Maxima accounts
            TrainingProgramSeeder::class, // 2nd: needs the Maxima user
            OsyProfileSeeder::class,      // 3rd: needs the SK users
            ReferralSeeder::class,        // 4th: needs OSY profiles + programs
            AnnouncementSeeder::class,    // 5th: needs the Maxima users + programs
            NotificationSeeder::class,    // 6th: needs referrals + status logs
        ]);
    }
}