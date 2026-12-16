<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業登録</title>
</head>
<body>
    <h1>授業登録</h1>

    <form action="{{ route('entries.store') }}" method="POST">
        @csrf

        <label for="course_id">授業を選択してください</label>

        <select name="course_id" id="course_id">
            <option value="">授業を選択</option>

            @foreach ($courses as $course)
                <option value="{{ $course->id }}"
                    {{ old('course_id') == $course->id ? 'selected' : '' }}>
                    {{ ['日', '月', '火', '水', '木', '金', '土'][$course->day] ?? $course->day }}{{ $course->period }}
                    {{ $course->name }}（{{ $course->teacher }}）
                </option>
            @endforeach
        </select>

        @error('course_id')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">登録する</button>
    </form>

    <p><a href="{{ route('entries.index') }}">時間割一覧に戻る</a></p>
</body>
</html>