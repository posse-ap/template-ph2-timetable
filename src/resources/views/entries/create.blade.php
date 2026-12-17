 <h1>授業登録</h1>

    <form action="/entries" method="POST">
        @csrf
    <label> 曜日 </label>
    <input type ="number" name="day" min="1" max="5">>
    @error('day')
    <p>{{ $message }}</p>
@enderror
    
     <label>時限</label>
        <input type="number" name="period" min="1" max="6">

        <label>授業名</label>
        <input type="text" name="title">

        <label>教室</label>
        <input type="text" name="room">

        <button type="submit">登録</button>
    </form>
</body>
</html>
