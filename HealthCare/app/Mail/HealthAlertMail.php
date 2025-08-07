<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HealthAlertMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $sensorReading;
    public $issues;
    public $timestamp;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $sensorReading, $issues, $timestamp)
    {
        $this->user = $user;
        $this->sensorReading = $sensorReading;
        $this->issues = $issues;
        $this->timestamp = $timestamp;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Health Alert Mail',
        );
    }

    public function build()
    {
        return $this->markdown('emails.health.alert')
            ->subject('Health Alert Notification')
            ->with([
                'alertMessage' => 'Your health data indicates a potential issue. Please check your readings.',
                'user' => $this->user,
                'sensorReading' => $this->sensorReading,
                'issues' => $this->issues,
                'timestamp' => $this->timestamp,
            ]);
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.health.alert',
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
