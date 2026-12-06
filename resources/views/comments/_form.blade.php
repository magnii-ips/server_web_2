@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<div style="margin-bottom: 10px;">
    <label for="author">Автор</label><br>
    <input type="text" id="author" name="author" value="{{ old('author', $comment->author ?? '') }}" style="width: 400px;">
</div>

<div style="margin-bottom: 10px;">
    <label for="text">Комментарий</label><br>
    <textarea id="text" name="text" rows="5" style="width: 400px;">{{ old('text', $comment->text ?? '') }}</textarea>
</div>