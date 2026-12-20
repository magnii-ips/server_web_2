@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Комментарии на модерации</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($comments as $comment)
        <div class="card mb-3">
            <div class="card-body">
                <div class="text-muted small mb-2">
                    Статья:
                    <a href="{{ url('/articles/' . $comment->article_id) }}">
                        {{ $comment->article?->name ?? ('#' . $comment->article_id) }}
                    </a>
                    | Автор: {{ $comment->user?->name ?? $comment->author_name ?? 'Пользователь' }}
                </div>

                <p class="mb-3">{{ $comment->body }}</p>

                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('moderation.comments.approve', $comment) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success btn-sm">Принять</button>
                    </form>

                    <form method="POST" action="{{ route('moderation.comments.reject', $comment) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Отклонить</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Комментариев, ожидающих модерации, нет.</div>
    @endforelse

    {{ $comments->links() }}
</div>
@endsection