<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $bills;
    public $subject;
    public $messageBody;

    /**
     * __construct
     *
     * @param  mixed $subject
     * @param  mixed $messageBody
     * @return void
     */
    public function __construct($bills)
    {
        // Menyimpan data subjek dan pesan
        $this->bills = $bills;
    }

    /**
     * Bangun email yang akan dikirimkan.
     *
     * @return void
     */
    public function build()
    {
        // Menentukan view yang akan digunakan untuk email
        return $this->subject('Reminder Due Account Starlink')
            ->view('emails.notification')
            ->with(['bills' => $this->bills]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reminder Due Account Starlink',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notification',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
