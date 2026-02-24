<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $passengers;

    /**
     * Create a new message instance.
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
        $this->passengers = $booking->passengers;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $html = view('bookings.ticket', ['booking' => $this->booking, 'passengers' => $this->passengers])->render();
        $subject = 'Your Flight Ticket - Booking ' . strtoupper(substr(md5($this->booking->id), 0, 8));

        $mail = $this->subject($subject)
                     ->view('emails.ticket')
                     ->with(['booking' => $this->booking]);

        // Attach PDF if Dompdf available
        if (class_exists('Dompdf\\Dompdf')) {
            try {
                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $pdfOutput = $dompdf->output();
                $mail->attachData($pdfOutput, 'ticket_' . $this->booking->id . '.pdf', [
                    'mime' => 'application/pdf',
                ]);
            } catch (\Exception $e) {
                // fallback to HTML attachment
                $mail->attachData($html, 'ticket_' . $this->booking->id . '.html', [
                    'mime' => 'text/html',
                ]);
            }
        } else {
            // Dompdf not installed: attach HTML
            $mail->attachData($html, 'ticket_' . $this->booking->id . '.html', [
                'mime' => 'text/html',
            ]);
        }

        return $mail;
    }
}
