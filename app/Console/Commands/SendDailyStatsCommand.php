<?php

namespace App\Console\Commands;

use App\Mail\DailyStatsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStatsCommand extends Command
{
    protected $signature = 'stats:send-daily';

    protected $description = 'Отправка модераторам статистики просмотров статей и новых комментариев за день';

    public function handle(): int
    {
        $today = now()->toDateString();

        $viewsCount = ArticleView::whereDate('created_at', $today)->count();
        $commentsCount = Comment::whereDate('created_at', $today)->count();

        $moderators = User::where('role_id', 1)->pluck('email')->filter();

        if ($moderators->isEmpty()) {
            $this->warn('Модераторы с email не найдены.');
            return self::FAILURE;
        }

        foreach ($moderators as $email) {
            Mail::to($email)->send(new DailyStatsMail($viewsCount, $commentsCount, $today));
        }

        $this->info("Статистика за {$today} отправлена ({$moderators->count()} адресатам).");

        return self::SUCCESS;
    }
}