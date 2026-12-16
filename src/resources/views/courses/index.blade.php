<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業一覧</title>
</head>
<body>
    <h1>授業一覧</h1>

    <p>
        <a href="{{ route('entries.index') }}">時間割を見る</a>
    </p>

    <table border="1">
        <thead>
            <tr>
                <th>授業コード</th>
                <th>授業名</th>
                <th>担当教員</th>
                <th>曜日</th>
                <th>時限</th>
                <th>教室</th>
                <th>登録状況</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->teacher }}</td>
                    <td>{{ ['日', '月', '火', '水', '木', '金', '土'][$course->day] ?? $course->day }}</td>
                    <td>{{ $course->period }}</td>
                    <td>{{ $course->room }}</td>
                    <td>
                        {{ $course->timetableEntries->isNotEmpty() ? '登録済み' : '未登録' }}
                    </td>
                    <td>
                       @if ($course->timetableEntries->isEmpty())
    <form action="{{ route('courses.store', $course) }}" method="POST">
        @csrf
        <button type="submit">登録する</button>
    </form>
@else
    登録済み
@endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>