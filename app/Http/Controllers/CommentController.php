<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $user = $request->user();
        $authorName = $user?->name ?? 'Пользователь';

        $article->comments()->create([
            'user_id'     => $user?->id,
            'author'      => $authorName,
            'author_name' => $authorName,
            'text'        => $validated['body'],
            'body'        => $validated['body'],
            'is_approved' => false,
        ]);

        return back()->with('status', 'Комментарий отправлен на модерацию.');
    }

    public function moderationIndex()
    {
        $comments = Comment::with(['article', 'user'])
            ->where('is_approved', false)
            ->latest()
            ->paginate(10);

        return view('comments.moderation', [
            'comments' => $comments,
        ]);
    }

    public function approve(Comment $comment)
    {
        $comment->update([
            'is_approved' => true,
        ]);

        return back()->with('success', 'Комментарий одобрен.');
    }

    public function reject(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Комментарий отклонён и удалён.');
    }
}