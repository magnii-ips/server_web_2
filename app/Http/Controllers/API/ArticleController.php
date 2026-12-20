<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\ArticleCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    private const PER_PAGE = 5;
    private const INDEX_PAGES_KEY = 'articles.index.pages';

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

    private function forgetIndexCache(): void
    {
        $pages = Cache::get(self::INDEX_PAGES_KEY, []);

        foreach ($pages as $page) {
            Cache::forget("articles.index.page.{$page}");
        }

        Cache::forget('articles.index.page.1');
        Cache::forget(self::INDEX_PAGES_KEY);
    }

    // Список с пагинацией
    public function index()
    {
        $page = max(1, (int) request()->get('page', 1));
        $cacheKey = "articles.index.page.{$page}";

        $pages = Cache::get(self::INDEX_PAGES_KEY, []);
        if (!in_array($page, $pages, true)) {
            $pages[] = $page;
            Cache::forever(self::INDEX_PAGES_KEY, $pages);
        }

        $articles = Cache::remember($cacheKey, now()->addMinutes(10), function () {
            return Article::orderBy('date', 'desc')->paginate(self::PER_PAGE);
        });

        return response()->json($articles, 200);
    }

    // Сохранение новой статьи
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $validated = $request->validate($this->rules());

        $article = Article::create($validated);

        $this->forgetIndexCache();

        VeryLongJob::dispatch($article);
        broadcast(new NewArticleEvent($article));

        $readers = User::query()
            ->when(auth()->id(), fn ($query, $id) => $query->where('id', '!=', $id))
            ->get();

        if ($readers->isNotEmpty()) {
            Notification::send($readers, new ArticleCreatedNotification($article));
        }

        return response()->json([
            'message' => 'Статья создана',
            'article' => $article,
        ], 201);
    }

    // Просмотр одной статьи
    public function show(Article $article)
    {
        $cacheKey = "articles.show.{$article->id}";

        $cachedArticle = Cache::rememberForever($cacheKey, function () use ($article) {
            $article->load([
                'comments' => fn ($query) => $query->approved()->latest(),
            ]);

            return $article;
        });

        return response()->json([
            'article' => $cachedArticle,
        ], 200);
    }

    // Сохранение изменений
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', Article::class);

        $validated = $request->validate($this->rules());

        $article->update($validated);

        $this->forgetIndexCache();
        Cache::forget("articles.show.{$article->id}");

        return response()->json([
            'message' => 'Статья обновлена',
            'article' => $article->fresh(),
        ], 200);
    }

    // Удаление
    public function destroy(Article $article)
    {
        Gate::authorize('delete', Article::class);

        $articleId = $article->id;
        $article->delete();

        $this->forgetIndexCache();
        Cache::forget("articles.show.{$articleId}");

        return response()->json([
            'message' => 'Статья удалена',
        ], 200);
    }
}