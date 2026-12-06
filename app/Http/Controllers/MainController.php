<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    private function getArticles(): array
    {
        $json = file_get_contents(public_path('articles.json'));
        return json_decode($json, true);
    }

    public function index()
    {
        return view('home', ['articles' => $this->getArticles()]);
    }

    public function galery($id)
    {
        $articles = $this->getArticles();
        abort_unless(isset($articles[$id]), 404);

        return view('galery', ['article' => $articles[$id]]);
    }
}