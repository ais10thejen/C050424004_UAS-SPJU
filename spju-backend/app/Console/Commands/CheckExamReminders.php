<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JadwalUjian;
use App\Models\ReminderLog;
use App\Jobs\SendExamReminderJob;
use Illuminate\Support\Facades\DB;

class CheckExamReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exam:check-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check upcoming exam schedules starting within the configured threshold and trigger reminders.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $hours = config('exam.reminder_hours_before', 12);
        $now = now();
        $end = now()->addHours($hours);

        $this->info("Checking for exam schedules starting between {$now} and {$end}...");

        $query = JadwalUjian::whereDoesntHave('reminderLog');

        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $query->whereRaw("(tanggal_ujian || ' ' || jam_mulai) BETWEEN ? AND ?", [
                $now->toDateTimeString(),
                $end->toDateTimeString()
            ]);
        } else {
            $query->whereRaw("CONCAT(tanggal_ujian, ' ', jam_mulai) BETWEEN ? AND ?", [
                $now->toDateTimeString(),
                $end->toDateTimeString()
            ]);
        }

        $jadwals = $query->get();

        if ($jadwals->isEmpty()) {
            $this->info("No upcoming exam schedules found requiring reminders.");
            return Command::SUCCESS;
        }

        $this->info("Found {$jadwals->count()} schedule(s) to process.");

        foreach ($jadwals as $jadwal) {
            // Strict check for duplicate processing (idempotency)
            $alreadyProcessed = ReminderLog::where('jadwal_ujian_id', $jadwal->id)->exists();

            if (!$alreadyProcessed) {
                // Record the reminder log first to ensure atomic protection
                ReminderLog::create([
                    'jadwal_ujian_id' => $jadwal->id,
                    'dijalankan_at' => now(),
                ]);

                // Dispatch the background reminder job
                SendExamReminderJob::dispatch($jadwal->id);

                $this->info("Dispatched SendExamReminderJob for exam schedule ID: {$jadwal->id}");
            } else {
                $this->warn("Exam schedule ID {$jadwal->id} was already processed. Skipping.");
            }
        }

        $this->info("Finished processing exam reminders.");
        return Command::SUCCESS;
    }
}
