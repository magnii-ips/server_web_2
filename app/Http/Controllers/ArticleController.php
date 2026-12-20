<?php

namespace App\Http\Controllers;

use App\Mail\ArticleCreatedMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

class ArticleController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'shortDesc' => 'nullable|string|max:255',
            'desc' => 'required|string|min:10',
            'date' => 'required|date',
            'preview_image' => 'nullable|string|max:255',
            'full_image' => 'nullable|string|max:255',
        ];
    }

    // Список с пагинацией
    public function index()
    {
        $articles = Article::orderBy('date', 'desc')->paginate(5);

        return view('articles.index', ['articles' => $articles]);
    }

    // Форма создания
    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.create');
    }

    // Сохранение новой статьи
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $validated = $request->validate($this->rules());

        $article = Article::create($validated);

        $moderators = User::whereHas('role', fn ($q) => $q->where('slug', 'moderator'))
            ->whereNotNull('email')
            ->where('email', 'not like', '%@example.com')
            ->pluck('email')
            ->all();

        $recipients = !empty($moderators)
            ? $moderators
            : [config('mail.from.address')];

        Mail::to($recipients)->send(new ArticleCreatedMail($article));

        return redirect('/articles')->with('success', 'Статья создана');
    }

    // Просмотр одной статьи
    public function show(Article $article)
    {
        $article->load([
            'comments' => fn ($query) => $query->approved()->latest(),
        ]);

        return view('articles.show', ['article' => $article]);
    }

    // Форма редактирования
    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.edit', ['article' => $article]);
    }

    // Сохранение изменений
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $validated = $request->validate($this->rules());

        $article->update($validated);

        return redirect('/articles/' . $article->id)->with('success', 'Статья обновлена');
    }

    // Удаление
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect('/articles')->with('success', 'Статья удалена');
    }
}