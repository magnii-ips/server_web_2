<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyStatsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public int $viewsCount,
        public int $commentsCount,
        public string $date,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Статистика сайта за {$this->date}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.daily-stats',
        );
    }
}