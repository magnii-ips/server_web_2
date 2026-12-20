<?php

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogArticleViewMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('get')) {
            ArticleView::create([
                'url' => $request->fullUrl(),
            ]);
        }

        return $next($request);
    }
}