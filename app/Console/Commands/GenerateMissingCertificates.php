<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Models\Certificate;

class GenerateMissingCertificates extends Command
{
    protected $signature = 'certificates:generate-missing';
    protected $description = 'Generate certificates for attendances that don\'t have certificates';

    public function handle()
    {
        $this->info('Checking for missing certificates...');
        
        $attendances = Attendance::all();
        $created = 0;
        $skipped = 0;

        foreach ($attendances as $attendance) {
            // Check if certificate exists
            $exists = Certificate::where('event_id', $attendance->event_id)
                ->where('student_id', $attendance->student_id)
                ->exists();

            if (!$exists) {
                Certificate::create([
                    'event_id' => $attendance->event_id,
                    'student_id' => $attendance->student_id,
                    'form_completed' => false,
                ]);
                
                $this->line("✓ Created certificate for Student ID {$attendance->student_id}, Event ID {$attendance->event_id}");
                $created++;
            } else {
                $skipped++;
            }
        }

        $this->newLine();
        $this->info("✅ Done!");
        $this->info("Created: {$created} new certificates");
        $this->info("Skipped: {$skipped} (already existed)");
        
        return 0;
    }
}