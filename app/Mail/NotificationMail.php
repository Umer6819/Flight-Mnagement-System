<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userNotification;
    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct($userNotification, $user)
    {
        $this->userNotification = $userNotification;
        $this->user = $user;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->formatSubject($this->userNotification->type);
        
        return $this->subject($subject)
                     ->view('emails.notification')
                     ->with([
                         'notification' => $this->userNotification,
                         'user' => $this->user,
                         'message' => $this->userNotification->message,
                         'type' => $this->userNotification->type,
                     ]);
    }

    /**
     * Format the email subject based on notification type
     */
    private function formatSubject(string $type): string
    {
        $subjects = [
            'booking_confirmed' => 'Booking Confirmation - Your Flight Ticket',
            'ticket_sent' => 'Your Flight Ticket is Ready',
            'flight_canceled' => 'Flight Cancellation Notice',
            'passenger_disapproved' => 'Passenger Status Update',
            'passenger_approved' => 'Passenger Approved',
            'flight_rescheduled' => 'Flight Rescheduled',
        ];

        return $subjects[$type] ?? 'Flight Management Notification';
    }
}
