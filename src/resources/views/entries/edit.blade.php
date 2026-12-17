
<h1>授業の編集</h1>

<form method="POST" action="/entries/{{ $entry->id }}">
    @csrf
    @method('PUT')

    <div>
        <label>授業名</label>
        <input type="text" name="title" value="{{ $entry->title }}">
         @error('title')
        <p>{{ $message }}</p>
    @enderror
    </div>

    <div>
        <label>教室</label>
        <input type="text" name="room" value="{{ $entry->room }}">
    </div>

    <button type="submit">更新する</button>
</form>
