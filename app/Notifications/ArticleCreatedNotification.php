<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ArticleCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Article $article)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
{
    return [
        'article_id' => $this->article->id,
        'name' => $this->article->name,
        'url' => url('/articles/' . $this->article->id),
    ];
}
}