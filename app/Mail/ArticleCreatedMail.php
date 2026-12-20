<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ArticleCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Article $article
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новая статья: ' . $this->article->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.article-created',
            with: [
                'article' => $this->article,
            ],
        );
    }
}