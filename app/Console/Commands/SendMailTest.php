<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendMailTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send-mail';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email via Mailtrap to verify mail configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending test email to umerashraf8703@gmail.com...');

        try {
            Mail::raw('This is a test email from FlightMgmt. If you received this, your mail configuration is working!', function ($message) {
                $message->to('umerashraf8703@gmail.com')
                        ->subject('Test Email from FlightMgmt')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            $this->info('✓ Test email sent successfully!');
            $this->info('Check your Mailtrap inbox at https://mailtrap.io to confirm receipt.');
        } catch (\Exception $e) {
            $this->error('✗ Failed to send email: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
        }
    }
}
