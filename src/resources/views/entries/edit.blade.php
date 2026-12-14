@extends('layouts.app')

@section('title', '授業を編集 | POSSE大学 時間割アプリ')

@section('content')
    <div class="page-header">
        <h1 class="page-title">授業を編集</h1>
        <a href="{{ route('entries.index') }}" class="btn btn-secondary">一覧に戻る</a>
    </div>

    <div class="panel panel--narrow">
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>入力内容を確認してください。</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('entries.update', $entry) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="day" class="form-label">曜日<span class="form-required">必須</span></label>
                <select id="day" name="day" class="form-control @error('day') form-control--error @enderror" required>
                    <option value="">曜日を選択してください</option>
                    @foreach ($days as $value => $label)
                        <option value="{{ $value }}" @selected((string) old('day', $entry->day) === (string) $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('day')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="period" class="form-label">時限（1〜6限）<span class="form-required">必須</span></label>
                <input
                    id="period"
                    name="period"
                    type="number"
                    min="1"
                    max="6"
                    value="{{ old('period', $entry->period) }}"
                    class="form-control @error('period') form-control--error @enderror"
                    required
                >
                @error('period')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="title" class="form-label">授業名<span class="form-required">必須</span></label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $entry->title) }}"
                    class="form-control @error('title') form-control--error @enderror"
                    required
                >
                @error('title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="room" class="form-label">教室</label>
                <input
                    id="room"
                    name="room"
                    type="text"
                    value="{{ old('room', $entry->room) }}"
                    class="form-control @error('room') form-control--error @enderror"
                    placeholder="例：3号館 201教室"
                >
                @error('room')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <span class="form-label">休講設定</span>
                <input type="hidden" name="is_cancelled" value="0">
                <label for="is_cancelled" class="form-checkbox-box">
                    <input
                        id="is_cancelled"
                        name="is_cancelled"
                        type="checkbox"
                        value="1"
                        @checked((bool) old('is_cancelled', $entry->is_cancelled))
                    >
                    <span>この授業を休講にする</span>
                </label>
                @error('is_cancelled')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="cancellation_note" class="form-label">休講連絡メモ</label>
                <textarea
                    id="cancellation_note"
                    name="cancellation_note"
                    rows="4"
                    class="form-control @error('cancellation_note') form-control--error @enderror"
                    placeholder="例：12/15は教員出張のため休講。補講日は後日連絡。"
                >{{ old('cancellation_note', $entry->cancellation_note) }}</textarea>
                <p class="form-help">任意入力（1000文字以内）。休講理由や補講・課題の連絡を記録できます。</p>
                @error('cancellation_note')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">更新する</button>
                <a href="{{ route('entries.index') }}" class="btn btn-secondary">キャンセル</a>
            </div>
        </form>
    </div>
@endsection
