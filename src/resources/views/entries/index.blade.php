
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業一覧</title>
</head>
<body>

    <h1>授業一覧</h1>

    @if ($entries->isEmpty())
        <p>まだ授業が登録されていません</p>
    @else
        <table border="1">
            <tr>
                <th>曜日</th>
                <th>時限</th>
                <th>授業名</th>
                <th>教室</th>
                <th>操作</th>
            </tr>

    
     @foreach ($entries as $entry)
     <tr>
    <td>{{ $entry->day }}</td>
    <td>{{ $entry->period }}</td>
    <td>{{ $entry->title }}</td>
    <td>{{ $entry->room }}</td>

    <td>
        <a href="/entries/{{ $entry->id }}/edit">編集</a>

        <form method="POST" action="/entries/{{ $entry->id }}">
            @csrf
            @method('DELETE')

            <button type="submit">削除</button>
        </form>
    </td>
</tr>  
@endforeach

\</table>
    @endif   

</body>
</html>
