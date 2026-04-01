<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PerfumePurchesed extends Mailable
{
    use Queueable, SerializesModels;
    public $buyer;
    public $perfume;
    /**
     * Create a new message instance.
     */
    public function __construct($buyer, $perfume)
    {
        $this->buyer = $buyer;
        $this->perfume = $perfume;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Perfume Purchese',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.perfume-purchsed',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];
        if($this->buyer->resume){
            $attachments[] = Attachment::fromPath(storage_path('app/public/' . $this->buyer->resume))
            ->as('resume.pdf')->withMime('application/pdf');
        }
        return $attachments;
    }
}
