<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function read(string $notificationId): RedirectResponse
    {
        $user = auth()->user();

        $notification = DatabaseNotification::query()
            ->where('id', $notificationId)
            ->where('notifiable_id', $user->id)
            ->where('notifiable_type', $user->getMorphClass())
            ->firstOrFail();

        $notification->markAsRead();

        $targetUrl = $notification->data['url']
            ?? (isset($notification->data['article_id'])
                ? url('/articles/' . $notification->data['article_id'])
                : url('/articles'));

        return redirect($targetUrl);
    }
}