<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetableEntry extends Model
{
    protected $fillable = [
        'day',
        'period',
        'title',
        'room',
        'is_cancelled',
        'cancellation_note',
    ];

    /**
     * カラムの型キャスト定義
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_cancelled' => 'boolean',
        ];
    }
}
