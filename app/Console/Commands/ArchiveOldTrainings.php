<?php

namespace App\Console\Commands;

use App\Enums\TrainingStatus;
use App\Models\Training;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ArchiveOldTrainings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:archive-old-trainings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archive trainings that ended before today';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = Carbon::today()->toDateString();

        $count = Training::query()
            ->where('status', TrainingStatus::Published->value)
            ->whereDoesntHave('sessions', function ($query) use ($today) {
                $query->whereDate('end_date', '>=', $today);
            })
            ->update(['status' => TrainingStatus::Archived->value]);

        $this->info('Trainings archived: ' . $count);

        return Command::SUCCESS;
    }
}
