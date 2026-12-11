<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 休講フラグと休講連絡メモのカラムを追加する
     */
    public function up(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->boolean('is_cancelled')->default(false);
            $table->text('cancellation_note')->nullable();
        });
    }

    /**
     * 追加したカラムを削除して元に戻す
     */
    public function down(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->dropColumn(['is_cancelled', 'cancellation_note']);
        });
    }
};
