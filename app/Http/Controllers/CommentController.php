<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        Gate::authorize('create-comment');

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $user = $request->user();

        $article->comments()->create([
            'user_id' => $user->id,
            'author'  => $user->name,
            'body'    => $validated['body'],
        ]);

        return back()->with('success', 'Комментарий добавлен.');
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        return view('comments.edit', [
            'comment' => $comment,
        ]);
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $comment->update($validated);

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Комментарий обновлён.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $articleId = $comment->article_id;
        $comment->delete();

        return redirect()
            ->route('articles.show', $articleId)
            ->with('success', 'Комментарий удалён.');
    }
}