<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業を編集</title>
</head>
<body>
    <h2>授業を編集する</h2>

    <form method="POST" action="/entries/{{ $entry->id }}">
        @csrf
        @method('PUT')

        <p>
            <label for="title">授業名</label>
            <input type="text" name="title" id="title" value="{{ old('title', $entry->title) }}">
            @error('title')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="room">教室</label>
            <input type="text" name="room" id="room" value="{{ old('room', $entry->room) }}">
            @error('room')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">更新する</button>
    </form>

    <p><a href="/entries">一覧に戻る</a></p>
</body>
</html>