<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimetableEntry;

class TimetableEntryController extends Controller
{
    // 授業一覧を表示する
    public function index()
    {
        $entries = TimetableEntry::orderBy('day')
            ->orderBy('period')
            ->get();

        return view('entries.index', [
            'entries' => $entries
        ]);
    }

    // 授業登録画面を表示する
    public function create()
    {
        return view('entries.create');
    }

    // 授業を登録する
    public function store(Request $request)
    {
        // 入力内容をチェックする
        $validated = $request->validate([
            'title' => ['required'],
            'day' => ['required', 'integer', 'between:1,5'],
            'period' => ['required', 'integer', 'between:1,6'],
        ], [
            'title.required' => '授業名を入力してください',
            'day.required' => '曜日は1〜5で入力してください',
            'day.integer' => '曜日は1〜5で入力してください',
            'day.between' => '曜日は1〜5で入力してください',
            'period.required' => '時限は1〜6で入力してください',
            'period.integer' => '時限は1〜6で入力してください',
            'period.between' => '時限は1〜6で入力してください',
        ]);

        // 同じ曜日・時限に授業があるか確認する
        $exists = TimetableEntry::where('day', $validated['day'])
            ->where('period', $validated['period'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'day' => 'その曜日・時限にはすでに授業が登録されています'
            ])->withInput();
        }

        // 授業を登録する
        TimetableEntry::create([
            'day' => $validated['day'],
            'period' => $validated['period'],
            'title' => $validated['title'],
            'room' => $request->room,
        ]);

        return redirect('/entries/create');
    }

    // 授業の編集内容を保存する
    public function update(Request $request, $id)
    {
        $entry = TimetableEntry::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required'],
        ], [
            'title.required' => '授業名を入力してください',
        ]);

        $entry->update([
            'title' => $validated['title'],
            'room' => $request->room,
        ]);

        return redirect('/entries');
    }

    // 授業編集画面を表示する
    public function edit($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        return view('entries.edit', [
            'entry' => $entry
        ]);
    }

    // 授業を削除する
    public function destroy($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        $entry->delete();

        return redirect('/entries');
    }
}
