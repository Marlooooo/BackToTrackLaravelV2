<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
   public function run(): void
   {
      $maximas = User::where('role', 'maxima_tesda_school')->orderBy('id')->get();

      if ($maximas->isEmpty()) {
         $this->command->error('MAXIMA user missing. Run UserSeeder first.');
         return;
      }

      foreach ($this->rows() as $i => $row) {
         $programId = $row['program']
            ? TrainingProgram::where('name', $row['program'])->value('id')
            : null;

         if ($row['program'] && !$programId) {
            $this->command->warn("Skipped '{$row['title']}': program not found.");
            continue;
         }

         Announcement::updateOrCreate(
            ['title' => $row['title']],
            [
               'training_program_id' => $programId,
               'posted_by' => $maximas[$i % $maximas->count()]->id,
               'content' => $row['content'],
               'posted_at' => $row['posted_at'],
            ]
         );
      }
   }

   // program name (null = general), title, content, posted_at
   private function rows(): array
   {
      return [
         [
            'program' => null,
            'title' => 'Welcome to the BackToTrack Training Program',
            'content' => 'Welcome, enrollees! Please attend your sessions on time, wear proper attire, and coordinate with your SK official for any concerns about your attendance.',
            'posted_at' => '2026-10-01 09:00:00',
         ],
         [
            'program' => null,
            'title' => 'Office Hours Update',
            'content' => 'The Maxima TESDA office is open Monday to Friday, 8:00 AM to 5:00 PM. Please bring a valid ID when submitting your requirements.',
            'posted_at' => '2026-11-12 08:30:00',
         ],
         [
            'program' => null,
            'title' => 'Enrollment Open for the Next Batch',
            'content' => 'Referrals for the next batch are now open. SK officials may refer registered OSYs to any available program until slots are filled.',
            'posted_at' => '2026-11-18 10:00:00',
         ],
         [
            'program' => 'Cookery NC II',
            'title' => 'Cookery: Bring Your Own Apron and Knife Set',
            'content' => 'Cookery trainees are reminded to bring a clean apron, hairnet, and knife set starting next week. Closed shoes are required inside the kitchen.',
            'posted_at' => '2026-10-16 14:00:00',
         ],
         [
            'program' => 'Plumbing NC II',
            'title' => 'Plumbing: Safety Gear Required',
            'content' => 'Plumbing trainees must wear work gloves, safety goggles, and safety shoes during all workshop sessions. Gear is not allowed to be shared.',
            'posted_at' => '2026-10-16 15:00:00',
         ],
         [
            'program' => 'Computer Systems Servicing NC II',
            'title' => 'Computer Systems Servicing: Lab Schedule Change',
            'content' => 'The hands-on lab session this Friday moves to 1:00 PM. Lecture sessions remain at the usual time.',
            'posted_at' => '2026-11-13 11:00:00',
         ],
         [
            'program' => 'Barista NC II',
            'title' => 'Barista: Mid-training Assessment',
            'content' => 'The mid-training assessment will be held next week. Review espresso preparation and customer service procedures.',
            'posted_at' => '2026-11-16 09:30:00',
         ],
         [
            'program' => 'Bread and Pastry Production NC II',
            'title' => 'Bread and Pastry: Slots Available',
            'content' => 'A few slots are still available for the next Bread and Pastry batch. Ask your SK official to submit your referral.',
            'posted_at' => '2026-11-17 13:00:00',
         ],
         [
            'program' => null,
            'title' => 'Requirements Checklist for Enrollment',
            'content' => 'Accepted OSYs must complete all required documents before they can be enrolled. Submit them at the Maxima TESDA office during office hours.',
            'posted_at' => '2026-10-05 09:00:00',
         ],
         [
            'program' => null,
            'title' => 'Attendance Policy Reminder',
            'content' => 'Trainees with repeated unexcused absences may be dropped from the program. Please send your reason for absence through your SK official as early as possible.',
            'posted_at' => '2026-10-12 08:00:00',
         ],
         [
            'program' => null,
            'title' => 'Batch 1 Orientation',
            'content' => 'The orientation for Batch 1 trainees will be held at the Maxima TESDA Training Center. Attendance is required for all enrolled OSYs.',
            'posted_at' => '2026-10-15 10:00:00',
         ],
         [
            'program' => null,
            'title' => 'Holiday Schedule Notice',
            'content' => 'Training sessions are suspended on declared national holidays. Make-up sessions will be announced by your trainer.',
            'posted_at' => '2026-11-14 09:00:00',
         ],
         [
            'program' => null,
            'title' => 'Next Batch Starts November 30',
            'content' => 'Accepted OSYs for the next batch will start on November 30. Please report on time and bring a valid ID.',
            'posted_at' => '2026-11-19 09:00:00',
         ],
         [
            'program' => 'Housekeeping NC II',
            'title' => 'Housekeeping: Uniform and Supplies',
            'content' => 'Housekeeping trainees should wear a clean uniform and closed shoes. Cleaning supplies will be provided by the training center.',
            'posted_at' => '2026-10-17 10:00:00',
         ],
         [
            'program' => 'Hairdressing NC II',
            'title' => 'Hairdressing: Bring Your Own Kit',
            'content' => 'Hairdressing trainees are advised to bring a basic kit with scissors, comb, and cape starting next week.',
            'posted_at' => '2026-10-18 11:00:00',
         ],
         [
            'program' => 'Electrical Installation and Maintenance NC II',
            'title' => 'Electrical: Safety Orientation',
            'content' => 'A safety orientation on electrical tools and wiring is required before any hands-on work. Bring rubber-soled shoes.',
            'posted_at' => '2026-10-19 08:30:00',
         ],
         [
            'program' => 'Electrical Installation and Maintenance NC II',
            'title' => 'Electrical: Practical Exam Schedule',
            'content' => 'The practical exam schedule has been posted at the training center. Review wiring diagrams and circuit testing procedures.',
            'posted_at' => '2026-11-15 13:30:00',
         ],
         [
            'program' => 'Tile Setting NC II',
            'title' => 'Tile Setting: Workshop Rules',
            'content' => 'Tile Setting trainees must wear safety shoes and goggles inside the workshop. Tools must be returned after every session.',
            'posted_at' => '2026-10-20 09:00:00',
         ],
         [
            'program' => 'Electronics Products Assembly & Services NC II',
            'title' => 'Electronics: Tools Reminder',
            'content' => 'Trainees should bring a screwdriver set, work gloves, and a change of clothes. Soldering equipment is provided by the training center.',
            'posted_at' => '2026-10-21 10:30:00',
         ],
         [
            'program' => 'Beauty Care (Nail Care) Services NC II',
            'title' => 'Nail Care: Slots Available',
            'content' => 'Slots are still open for Nail Care in the next batch. Ask your SK official to submit your referral.',
            'posted_at' => '2026-11-10 09:00:00',
         ],
         [
            'program' => 'Hilot (Wellness Massage) NC II',
            'title' => 'Hilot: Requirements Update',
            'content' => 'Hilot applicants must submit a medical certificate together with the other requirements before enrollment.',
            'posted_at' => '2026-11-11 14:00:00',
         ],
         [
            'program' => 'Barista NC II',
            'title' => 'Barista: Practical Assessment Results',
            'content' => 'Results of the practical assessment are available at the Maxima office. Trainees who passed may claim their certificates.',
            'posted_at' => '2026-11-18 15:00:00',
         ],
         [
            'program' => 'Cookery NC II',
            'title' => 'Cookery: Practical Exam Next Week',
            'content' => 'The Cookery practical exam is scheduled for next week. Prepare your mise en place and review food safety standards.',
            'posted_at' => '2026-11-19 08:30:00',
         ],
         [
            'program' => 'Computer Systems Servicing NC II',
            'title' => 'Computer Systems Servicing: Bring a Flash Drive',
            'content' => 'Trainees are advised to bring a flash drive for lesson files and software installers used in the lab.',
            'posted_at' => '2026-10-22 13:00:00',
         ],
         [
            'program' => 'Plumbing NC II',
            'title' => 'Plumbing: Workshop Cleanup Schedule',
            'content' => 'Plumbing trainees will take turns cleaning the workshop after each session. The schedule is posted on the bulletin board.',
            'posted_at' => '2026-11-17 16:00:00',
         ],
      ];
   }
}