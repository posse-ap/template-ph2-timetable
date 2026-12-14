<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * 曜日（1〜5）と時限（1〜6）の範囲を守る CHECK 制約を追加する
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE timetable_entries ADD CONSTRAINT timetable_entries_day_check CHECK (day BETWEEN 1 AND 5)');
        DB::statement('ALTER TABLE timetable_entries ADD CONSTRAINT timetable_entries_period_check CHECK (period BETWEEN 1 AND 6)');
    }

    /**
     * 追加した CHECK 制約を削除して元に戻す
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE timetable_entries DROP CONSTRAINT IF EXISTS timetable_entries_day_check');
        DB::statement('ALTER TABLE timetable_entries DROP CONSTRAINT IF EXISTS timetable_entries_period_check');
    }
};
