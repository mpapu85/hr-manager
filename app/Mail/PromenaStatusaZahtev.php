<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PromenaStatusaZahtev extends Mailable
{
    use Queueable, SerializesModels;

    public $zahtev;
    public $podaci;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($podaci, $zahtev)
    {
        $this->zahtev = $zahtev;
        $this->podaci = $podaci;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Odgovor na zahtev za godišnji odmor '.'('.$this->zahtev->radnik->RADNIK.')',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.promenaStatusaZahtev',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
