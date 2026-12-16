<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>時間割一覧</title>
</head>
<body>
    <h1>時間割一覧</h1>

    <p>
        <a href="{{ route('entries.create') }}">授業を登録する</a>
    </p>

    <table border="1">
        <thead>
            <tr>
                <th>曜日</th>
                <th>時限</th>
                <th>授業名</th>
                <th>担当教員</th>
                <th>教室</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($entries as $entry)
                <tr>
                    <td>{{ ['日', '月', '火', '水', '木', '金', '土'][$entry->course->day] ?? $entry->course->day }}</td>
                    <td>{{ $entry->course->period }}</td>
                    <td>{{ $entry->course->name }}</td>
                    <td>{{ $entry->course->teacher }}</td>
                    <td>{{ $entry->course->room }}</td>
                    <td>
                        <form action="{{ route('entries.destroy', $entry) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">削除</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">登録された授業はありません。</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
