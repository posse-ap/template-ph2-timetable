<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業の登録</title>
</head>
<body>
    <h1>授業の登録</h1>

    <form method="POST" action="/entries">
        @csrf

        <p>
            <label>曜日
                <select name="day">
                    <option value="1">月</option>
                    <option value="2">火</option>
                    <option value="3">水</option>
                    <option value="4">木</option>
                    <option value="5">金</option>
                </select>
            </label>
        </p>

        <p>
            <label>時限
                <select name="period">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}">{{ $i }}限</option>
                    @endfor
                </select>
            </label>
        </p>

        <p>
            <label>授業名
                <input type="text" name="title" required maxlength="255">
            </label>
        </p>

        <p>
            <label>教室
                <input type="text" name="room" maxlength="255">
            </label>
        </p>

        <button type="submit">登録</button>
    </form>

    <p><a href="/entries">一覧に戻る</a></p>
</body>
</html>