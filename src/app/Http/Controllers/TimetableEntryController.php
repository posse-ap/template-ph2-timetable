<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TimetableEntryController extends Controller
{
    /**
     * 曜日番号と表示名の対応
     *
     * @var array<int, string>
     */
    private const DAYS = [
        1 => '月曜日',
        2 => '火曜日',
        3 => '水曜日',
        4 => '木曜日',
        5 => '金曜日',
    ];

    /**
     * 時限の一覧
     *
     * @var list<int>
     */
    private const PERIODS = [1, 2, 3, 4, 5, 6];

    public function index()
    {
        $entries = TimetableEntry::orderBy('day')->orderBy('period')->get();

        // 時間割グリッド表示用に「[時限][曜日] => 授業」の形に整理する
        $timetableGrid = [];
        foreach ($entries as $entry) {
            $timetableGrid[$entry->period][$entry->day] = $entry;
        }

        return view('entries.index', [
            'entries' => $entries,
            'timetableGrid' => $timetableGrid,
            'days' => self::DAYS,
            'periods' => self::PERIODS,
        ]);
    }

    public function create()
    {
        return view('entries.create', [
            'days' => self::DAYS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateEntry($request);

        try {
            TimetableEntry::create($validated);
        } catch (UniqueConstraintViolationException) {
            return back()
                ->withErrors(['period' => '同じ曜日・時限にすでに授業が登録されています。'])
                ->withInput();
        }

        return redirect()
            ->route('entries.index')
            ->with('status', '授業を登録しました。');
    }

    public function edit(int $id)
    {
        $entry = TimetableEntry::findOrFail($id);

        return view('entries.edit', [
            'entry' => $entry,
            'days' => self::DAYS,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $entry = TimetableEntry::findOrFail($id);
        $validated = $this->validateEntry($request, $entry);

        try {
            // findOrFail で取得した対象レコード1件のみ更新する
            $entry->update($validated);
        } catch (UniqueConstraintViolationException) {
            return back()
                ->withErrors(['period' => '同じ曜日・時限にすでに授業が登録されています。'])
                ->withInput();
        }

        return redirect()
            ->route('entries.index')
            ->with('status', '授業を更新しました。');
    }

    public function destroy(int $id)
    {
        $entry = TimetableEntry::findOrFail($id);

        // findOrFail で取得した対象レコード1件のみ削除する
        $entry->delete();

        return redirect()
            ->route('entries.index')
            ->with('status', '授業を削除しました。');
    }

    /**
     * 授業の登録・更新リクエストをバリデーションして整形する
     *
     * @return array<string, mixed>
     */
    private function validateEntry(Request $request, ?TimetableEntry $entry = null): array
    {
        $periodRules = ['bail', 'required', 'integer', 'between:1,6'];

        // PostgreSQL で型エラーにならないよう、曜日が整数のときのみ重複チェックを行う
        $dayInput = $request->input('day');
        if (filter_var($dayInput, FILTER_VALIDATE_INT) !== false) {
            $uniqueRule = Rule::unique('timetable_entries', 'period')
                ->where(fn ($query) => $query->where('day', (int) $dayInput));

            // 編集時は自分自身のレコードを重複判定から除外する
            if ($entry !== null) {
                $uniqueRule->ignore($entry->id);
            }

            $periodRules[] = $uniqueRule;
        }

        $validated = $request->validate(
            [
                'day' => ['required', 'integer', 'between:1,5'],
                'period' => $periodRules,
                'title' => ['required', 'string', 'max:255'],
                'room' => ['nullable', 'string', 'max:255'],
                'is_cancelled' => ['nullable', 'boolean'],
                'cancellation_note' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'day.required' => '曜日を選択してください。',
                'day.integer' => '曜日は数値で指定してください。',
                'day.between' => '曜日は月曜日〜金曜日の範囲で選択してください。',
                'period.required' => '時限を入力してください。',
                'period.integer' => '時限は整数で入力してください。',
                'period.between' => '時限は1〜6限の範囲で入力してください。',
                'period.unique' => '同じ曜日・時限にすでに授業が登録されています。',
                'title.required' => '授業名を入力してください。',
                'title.string' => '授業名は文字列で入力してください。',
                'title.max' => '授業名は255文字以内で入力してください。',
                'room.string' => '教室は文字列で入力してください。',
                'room.max' => '教室は255文字以内で入力してください。',
                'is_cancelled.boolean' => '休講フラグの値が正しくありません。',
                'cancellation_note.string' => '休講連絡メモは文字列で入力してください。',
                'cancellation_note.max' => '休講連絡メモは1000文字以内で入力してください。',
            ]
        );

        $validated['is_cancelled'] = (bool) ($validated['is_cancelled'] ?? false);

        return $validated;
    }
}
