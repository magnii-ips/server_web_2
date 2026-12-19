<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Article::class, ArticlePolicy::class);

        Gate::before(function (User $user, string $ability) {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });

        Gate::define('create-comment', function (User $user): bool {
            return true;
        });

        Gate::define('update-comment', function (User $user, Comment $comment): bool {
            return $comment->user_id !== null && $comment->user_id === $user->id;
        });

        Gate::define('delete-comment', function (User $user, Comment $comment): bool {
            return $comment->user_id !== null && $comment->user_id === $user->id;
        });

        Gate::define('manage-comment', function (User $user, Comment $comment): bool {
            return $comment->user_id !== null && $comment->user_id === $user->id;
        });
    }
}