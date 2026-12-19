<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Article::class, ArticlePolicy::class);

        Gate::before(function (User $user, string $ability): ?bool {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });

        Gate::define('create-comment', function (User $user): Response {
            return in_array($user->role?->slug, ['reader', 'moderator'], true)
                ? Response::allow()
                : Response::deny('Оставлять комментарии могут только авторизованные пользователи.');
        });

        Gate::define('manage-comment', function (User $user, Comment $comment): Response {
            return $user->isModerator()
                ? Response::allow()
                : Response::deny('Изменять и удалять комментарии может только модератор.');
        });
    }
}