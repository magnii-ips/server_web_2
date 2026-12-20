<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body>
    <h2>Добавлена новая статья</h2>
    <p><strong>Название:</strong> {{ $article->name }}</p>
    @if(!empty($article->shortDesc))
        <p><strong>Кратко:</strong> {{ $article->shortDesc }}</p>
    @endif
    <p><strong>Дата:</strong> {{ $article->date }}</p>
    <p><strong>Текст:</strong></p>
    <div>{!! nl2br(e($article->desc)) !!}</div>
    <p>
        <a href="{{ url('/articles/' . $article->id) }}">Открыть статью</a>
    </p>
</body>
</html>