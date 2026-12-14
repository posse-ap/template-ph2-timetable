@extends('layouts.app')

@section('title', 'マイ時間割・登録した授業 | POSSE大学 時間割アプリ')

@section('content')
    <div class="page-header">
        <h1 class="page-title">マイ時間割・登録した授業</h1>
        <a href="{{ route('entries.create') }}" class="btn btn-primary">＋ 授業を登録</a>
    </div>

    <section class="section">
        <h2 class="section-title">時間割表</h2>
        <div class="table-wrapper">
            <table class="timetable-grid">
                <thead>
                    <tr>
                        <th class="timetable-grid__period">時限</th>
                        @foreach ($days as $dayLabel)
                            <th>{{ $dayLabel }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periods as $period)
                        <tr>
                            <th class="timetable-grid__period">{{ $period }}限</th>
                            @foreach ($days as $dayNumber => $dayLabel)
                                @php
                                    $cellEntry = $timetableGrid[$period][$dayNumber] ?? null;
                                @endphp
                                <td>
                                    @if ($cellEntry)
                                        <div class="timetable-card {{ $cellEntry->is_cancelled ? 'timetable-card--cancelled' : '' }}">
                                            <div>
                                                @if ($cellEntry->is_cancelled)
                                                    <span class="badge badge-cancelled">休講</span>
                                                @else
                                                    <span class="badge badge-active">通常</span>
                                                @endif
                                            </div>
                                            <div class="timetable-card__title">{{ $cellEntry->title }}</div>
                                            @if ($cellEntry->room)
                                                <div class="timetable-card__room">教室：{{ $cellEntry->room }}</div>
                                            @endif
                                            @if ($cellEntry->cancellation_note)
                                                <div class="timetable-card__note">{{ $cellEntry->cancellation_note }}</div>
                                            @endif
                                            <div class="timetable-card__actions">
                                                <a href="{{ route('entries.edit', $cellEntry) }}" class="btn btn-secondary btn-sm">編集</a>
                                            </div>
                                        </div>
                                    @else
                                        <div class="timetable-grid__empty">—</div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">登録した授業一覧</h2>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>曜日</th>
                        <th>時限</th>
                        <th>授業名</th>
                        <th>教室</th>
                        <th>休講状態・連絡メモ</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr class="{{ $entry->is_cancelled ? 'row-cancelled' : '' }}">
                            <td>{{ $days[$entry->day] ?? $entry->day }}</td>
                            <td>{{ $entry->period }}限</td>
                            <td>{{ $entry->title }}</td>
                            <td>{{ $entry->room ?: '—' }}</td>
                            <td>
                                @if ($entry->is_cancelled)
                                    <span class="badge badge-cancelled">休講</span>
                                @else
                                    <span class="badge badge-active">通常</span>
                                @endif

                                @if ($entry->cancellation_note)
                                    <div class="note-text">{{ $entry->cancellation_note }}</div>
                                @else
                                    <div class="text-muted">連絡メモなし</div>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('entries.edit', $entry) }}" class="btn btn-secondary btn-sm">編集</a>
                                    <form
                                        action="{{ route('entries.destroy', $entry) }}"
                                        method="POST"
                                        class="inline-form"
                                        onsubmit="return confirm('この授業を削除してもよろしいですか？');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">削除</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">まだ授業が登録されていません。「＋ 授業を登録」から追加してください。</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
