<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'test:email {email?}';

    protected $description = 'Test email configuration';

    public function handle(): int
    {
        $email = $this->argument('email');

        if (! $email) {
            $admin = User::where('role', 'admin')->first();
            if (! $admin) {
                $this->error('No admin user found. Please provide an email address.');

                return Command::FAILURE;
            }
            $email = $admin->email;
        }

        $this->info('Sending test email to: '.$email);

        try {
            Mail::raw('This is a test email from LifeTag notification system. If you receive this, your email configuration is working correctly!', function ($message) use ($email) {
                $message->to($email)
                    ->subject('LifeTag - Email Test');
            });

            $this->info('✓ Test email sent successfully!');
            $this->info('Please check the inbox for: '.$email);

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to send email: '.$e->getMessage());

            return Command::FAILURE;
        }
    }
}
