<?php

namespace App\Jobs;

use App\Mail\ArticleCreatedMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Article $article)
    {
    }

    public function handle(): void
    {
        $moderators = User::whereHas('role', fn ($q) => $q->where('slug', 'moderator'))
            ->whereNotNull('email')
            ->where('email', 'not like', '%@example.com')
            ->pluck('email')
            ->all();

        $recipients = !empty($moderators)
            ? $moderators
            : [config('mail.from.address')];

        Mail::to($recipients)->send(new ArticleCreatedMail($this->article));
    }
}