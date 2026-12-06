<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    private function rules(): array
    {
        return [
            'author' => 'required|string|min:2|max:100',
            'text' => 'required|string|min:3|max:1000',
        ];
    }

    // Список комментариев показывается на странице статьи
    public function index(Article $article)
    {
        return redirect('/articles/' . $article->id);
    }

    public function create(Article $article)
    {
        return view('comments.create', ['article' => $article]);
    }

    public function store(Request $request, Article $article)
    {
        $validated = $request->validate($this->rules());

        $article->comments()->create($validated);

        return redirect('/articles/' . $article->id)->with('success', 'Комментарий добавлен');
    }

    public function show(Comment $comment)
    {
        return redirect('/articles/' . $comment->article_id);
    }

    public function edit(Comment $comment)
    {
        return view('comments.edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate($this->rules());

        $comment->update($validated);

        return redirect('/articles/' . $comment->article_id)->with('success', 'Комментарий обновлён');
    }

    public function destroy(Comment $comment)
    {
        $articleId = $comment->article_id;
        $comment->delete();

        return redirect('/articles/' . $articleId)->with('success', 'Комментарий удалён');
    }
}