@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<div style="margin-bottom: 10px;">
    <label for="name">Название</label><br>
    <input type="text" id="name" name="name" value="{{ old('name', $article->name ?? '') }}" style="width: 400px;">
</div>

<div style="margin-bottom: 10px;">
    <label for="shortDesc">Краткое описание</label><br>
    <input type="text" id="shortDesc" name="shortDesc" value="{{ old('shortDesc', $article->shortDesc ?? '') }}" style="width: 400px;">
</div>

<div style="margin-bottom: 10px;">
    <label for="desc">Полное описание</label><br>
    <textarea id="desc" name="desc" rows="6" style="width: 400px;">{{ old('desc', $article->desc ?? '') }}</textarea>
</div>

<div style="margin-bottom: 10px;">
    <label for="date">Дата</label><br>
    <input type="date" id="date" name="date" value="{{ old('date', $article->date ?? '') }}">
</div>

<div style="margin-bottom: 10px;">
    <label for="preview_image">Превью</label><br>
    <select id="preview_image" name="preview_image">
        @foreach (['preview.jpg', 'preview_2.jpg'] as $img)
            <option value="{{ $img }}" @selected(old('preview_image', $article->preview_image ?? '') === $img)>{{ $img }}</option>
        @endforeach
    </select>
</div>

<div style="margin-bottom: 10px;">
    <label for="full_image">Большая картинка</label><br>
    <select id="full_image" name="full_image">
        @foreach (['full.jpeg', 'full_2.jpeg'] as $img)
            <option value="{{ $img }}" @selected(old('full_image', $article->full_image ?? '') === $img)>{{ $img }}</option>
        @endforeach
    </select>
</div>