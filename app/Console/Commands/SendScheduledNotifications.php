<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendScheduledNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled notifications for appointments and inventory alerts';

    /**
     * Execute the console command.
     */
    public function handle(NotificationService $notificationService): int
    {
        $this->info('Checking for scheduled notifications...');

        // Check and send appointment reminders
        $this->info('Checking upcoming appointments...');
        $notificationService->checkUpcomingAppointments();

        // Check and send inventory alerts
        $this->info('Checking inventory levels...');
        $notificationService->checkInventoryLevels();

        $this->info('Scheduled notifications processed successfully!');

        return Command::SUCCESS;
    }
}
