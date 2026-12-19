@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@auth
    <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-2">
            <label for="body" class="form-label">Добавить комментарий</label>
            <textarea name="body" id="body" rows="3" class="form-control" required>{{ old('body') }}</textarea>
            @error('body')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Отправить</button>
    </form>
@else
    <p class="text-muted">Войдите, чтобы оставить комментарий.</p>
@endauth

@foreach ($article->comments()->with('user')->latest()->get() as $comment)
    <div class="border rounded p-3 mb-2">
        <div class="fw-bold">
            {{ $comment->user?->name ?? $comment->author ?? 'Пользователь' }}
        </div>
        <div class="mt-1">{{ $comment->body }}</div>

        @if (Gate::any(['update-comment', 'delete-comment'], $comment))
            <div class="mt-2 d-flex gap-2">
                @can('update-comment', $comment)
                    <a href="{{ route('comments.edit', $comment) }}" class="btn btn-outline-secondary btn-sm">
                        Редактировать
                    </a>
                @endcan

                @can('delete-comment', $comment)
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                    </form>
                @endcan
            </div>
        @endif
    </div>
@endforeach