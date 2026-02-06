<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewFollowerMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $follower,
        public User $followed,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Neuer Follower',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-follower',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
