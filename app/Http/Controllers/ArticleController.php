<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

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
        return view('articles.create');
    }

    // Сохранение новой статьи
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Article::create($validated);

        return redirect('/articles')->with('success', 'Статья создана');
    }

    // Просмотр одной статьи
    public function show(Article $article)
    {
        return view('articles.show', ['article' => $article]);
    }

    // Форма редактирования
    public function edit(Article $article)
    {
        return view('articles.edit', ['article' => $article]);
    }

    // Сохранение изменений
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate($this->rules());

        $article->update($validated);

        return redirect('/articles/' . $article->id)->with('success', 'Статья обновлена');
    }

    // Удаление
    public function destroy(Article $article)
    {
        $article->delete();

        return redirect('/articles')->with('success', 'Статья удалена');
    }
}