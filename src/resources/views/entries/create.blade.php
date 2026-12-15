<h1>授業を登録</h1>

<form method="POST" action="/entries">
    @csrf

    <div>
        <label for="day">曜日</label>
        <select id="day" name="day" required>
            <option value="">選択してください</option>
            @foreach ([1 => '月曜日', 2 => '火曜日', 3 => '水曜日', 4 => '木曜日', 5 => '金曜日'] as $day => $name)
                <option value="{{ $day }}" @selected(old('day') == $day)>{{ $name }}</option>
            @endforeach
        </select>
        @error('day')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="period">時限</label>
        <input id="period" type="number" name="period" min="1" max="6" value="{{ old('period') }}" required>
        @error('period')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="title">授業名</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}" required>
        @error('title')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="room">教室</label>
        <input id="room" type="text" name="room" value="{{ old('room') }}">
        @error('room')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <button type="submit">登録</button>
</form>
