<?php

namespace App\Console\Commands;

use App\Mail\SessionReminder;
use App\Models\Enrollment;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendSessionReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-session-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails 2 days before session start';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $targetDate = Carbon::now()->addDays(2)->toDateString();

        $enrollments = Enrollment::query()
            ->where('status', 'confirmed')
            ->whereHas('session', function ($query) use ($targetDate) {
                $query->whereDate('start_date', $targetDate);
            })
            ->with(['user', 'session.training'])
            ->get();

        foreach ($enrollments as $enrollment) {
            Mail::to($enrollment->user->email)->send(new SessionReminder($enrollment));
        }

        $this->info('Reminders sent: ' . $enrollments->count());

        return Command::SUCCESS;
    }
}
