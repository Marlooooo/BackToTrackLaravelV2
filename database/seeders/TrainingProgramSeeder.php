<?php

namespace Database\Seeders;

use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class TrainingProgramSeeder extends Seeder
{
   public function run(): void
   {
      $creator = User::where('role', 'maxima_tesda_school')->first();

      if (!$creator) {
         $this->command->error('No MAXIMA user found. Run UserSeeder first.');
         return;
      }

      // Row: name, days, hours, CTPR number, date issued, valid until
      $sectors = [
         'Tourism (Hotel & Restaurant)' => [
            ['Barista NC II', 23, 178, '20230129TRSBRT213009', '2024-05-06', '2029-05-07'],
            ['Bartending NC II', 55, 438, '201501042022', '2024-05-06', '2029-05-07'],
            ['Bread and Pastry Production NC II', 18, 141, '20180155TRSBPP209053', '2023-10-16', '2028-10-17'],
            ['Cookery NC II', 40, 316, '20180155TRSCOK214054', '2024-05-06', '2029-05-07'],
            ['Food & Beverage Services NC II', 44, 356, '201501042019', '2024-05-06', '2029-05-07'],
            ['Food & Beverage Services NC III', 44, 350, '20220155TRSFBS318067', '2022-09-02', '2027-09-01'],
            ['Front Offices Services NC II', 55, 420, '20220155TRSFOS213069', '2022-09-02', '2027-09-01'],
            ['Housekeeping NC II', 55, 436, '20230129TRSHSK213007', '2023-03-22', '2028-03-21'],
            ['Diploma in Culinary Technology', null, null, '01 - 55 DP 002 S. 2024', null, null],
            ['Diploma in Hospitality Management', null, null, '01 - 55 DP 001 S. 2024', null, null],
         ],
         'Social, Community Development and Other Service' => [
            ['Beauty Care (Skin Care) Services NC II', 38, 307, '20250155SOCBEC219009', '2025-01-21', '2030-01-22'],
            ['Beauty Care (Nail Care) Services NC II', 53, 421, '20250155SOCBCN220010', '2025-01-21', '2030-01-22'],
            ['Hairdressing NC II', 73, 581, '20240155SOCHDR220101', '2024-12-26', '2029-12-27'],
            ['Barbering NC II', 36, 285, null, null, null],
            ['Hilot (Wellness Massage) NC II', 23, 187, '20220155HHCIL208066', '2022-09-02', '2027-09-01'],
         ],
         'Electrical and Electronics' => [
            ['Computer Systems Servicing NC II', 35, 280, '20180155ELCCSS213047', '2024-05-31', '2029-06-01'],
            ['Photovoltaic Systems Installation NC II', 36, 284, '20230129CONPVI208010', '2023-10-16', '2028-07-25'],
            ['Electrical Installation and Maintenance NC II', 25, 196, '20190155ELCEIMS215038', '2024-05-31', '2029-06-01'],
            ['Electronics Products Assembly & Services NC II', 33, 268, '20220155ELCEPA213068', '2023-05-10', '2027-09-01'],
         ],
         'Information and Communication Technology' => [
            ['Visual Design Graphics NC III', 63, 501, '20200155ICTVGD318073', '2023-10-16', '2028-10-17'],
         ],
         'TVET' => [
            ['Trainers Methodology Level 1', 33, 264, '201401041010', '2023-10-16', '2028-10-17'],
         ],
         'Construction' => [
            ['Construction Painting NC II', 23, 178, '20190155CONCOP215062', '2023-10-16', '2028-10-17'],
            ['Plumbing NC I', 21, 168, '20210155CONPLM114061', '2023-10-16', '2028-10-17'],
            ['Plumbing NC II', 26, 202, '20210155CONPLM214062', '2023-10-16', '2028-10-17'],
            ['Tile Setting NC II', 15, 117, '20190155CONTIL218063', '2023-10-16', '2028-10-17'],
            ['Scaffolding Works NC II (Supported Type Scaffold)', 23, 181, '20190155CONSCA218064', '2023-10-16', '2028-10-17'],
         ],
      ];

      foreach ($sectors as $sector => $rows) {
         foreach ($rows as [$name, $days, $hours, $ctpr, $issued, $until]) {
            $program = TrainingProgram::firstOrNew(['name' => $name]);

            // Defaults only for new programs
            if (!$program->exists) {
               $program->fill([
                  'created_by' => $creator->id,
                  'description' => 'TESDA-registered qualification under the ' . $sector . ' sector.',
                  'requirements' => null,
                  'schedule' => 'Mon-Fri, 8:00 AM - 5:00 PM',
                  'slots' => 25,
                  'tesda_accredited' => true,
                  'status' => 'active',
               ]);
            }

            // Flyer fields always updated
            $program->fill([
               'sector' => $sector,
               'duration_days' => $days,
               'duration_hours' => $hours,
               'ctpr_number' => $ctpr,
               'date_issued' => $issued,
               'valid_until' => $until,
            ]);

            $program->save();
         }
      }
   }
}