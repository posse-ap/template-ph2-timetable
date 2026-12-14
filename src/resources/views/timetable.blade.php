@extends('layouts.app')

@section('title', '大学開講一覧 | POSSE大学 時間割アプリ')

@section('content')
    <div class="page-header">
        <h1 class="page-title">POSSE大学 時間割（開講一覧）</h1>
        <a href="{{ route('entries.index') }}" class="btn btn-secondary">マイ時間割へ</a>
    </div>

    <section class="section">
        <h2 class="section-title">区画1：月曜日の授業</h2>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>時限</th>
                        <th>授業名</th>
                        <th>担当教員</th>
                        <th>教室</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mondayCourses as $course)
                        <tr>
                            <td>{{ $course->period }}限</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->teacher }}</td>
                            <td>{{ $course->room }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">区画2：必修科目</h2>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>授業名</th>
                        <th>単位数</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requiredCourses as $course)
                        <tr>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->credits }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
