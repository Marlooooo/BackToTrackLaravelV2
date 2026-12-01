<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
   public function run(): void
   {
      $users = [
         // SK officials (8)
         ['name' => 'Ramon Dela Pena (SK Official)', 'email' => 'sk@backtotrack.test', 'role' => 'sk_officials'],
         ['name' => 'Angelo Macaraeg (SK Official)', 'email' => 'sk2@backtotrack.test', 'role' => 'sk_officials'],
         ['name' => 'Jasmine Cabading (SK Official)', 'email' => 'sk3@backtotrack.test', 'role' => 'sk_officials'],
         ['name' => 'Marvin Dulay (SK Official)', 'email' => 'sk4@backtotrack.test', 'role' => 'sk_officials'],
         ['name' => 'Cherry Anne Lagman (SK Official)', 'email' => 'sk5@backtotrack.test', 'role' => 'sk_officials'],
         ['name' => 'Renato Bugayong (SK Official)', 'email' => 'sk6@backtotrack.test', 'role' => 'sk_officials'],
         ['name' => 'Mylene Sarmiento (SK Official)', 'email' => 'sk7@backtotrack.test', 'role' => 'sk_officials'],
         ['name' => 'Jericho Palaganas (SK Official)', 'email' => 'sk8@backtotrack.test', 'role' => 'sk_officials'],

         // Maxima TESDA staff (3)
         ['name' => 'Liza Villanueva (Maxima TESDA)', 'email' => 'maxima@backtotrack.test', 'role' => 'maxima_tesda_school'],
         ['name' => 'Ernesto Calimlim (Maxima TESDA)', 'email' => 'maxima2@backtotrack.test', 'role' => 'maxima_tesda_school'],
         ['name' => 'Rosalie Dumlao (Maxima TESDA)', 'email' => 'maxima3@backtotrack.test', 'role' => 'maxima_tesda_school'],
      ];

      foreach ($users as $data) {
         $user = User::firstOrNew(['email' => $data['email']]);
         $user->name = $data['name'];
         $user->role = $data['role'];
         if (!$user->exists) {
            $user->password = 'password'; // hashed by the User cast
         }
         $user->email_verified_at = now();
         $user->must_change_password = false;
         $user->save();
      }
   }
}