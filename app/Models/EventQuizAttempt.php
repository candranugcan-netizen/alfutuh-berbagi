<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventQuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'nama_peserta',
        'no_hp',
        'total_soal',
        'jumlah_benar',
        'skor',
        'jawaban_json',
    ];

    protected $casts = [
        'total_soal' => 'integer',
        'jumlah_benar' => 'integer',
        'skor' => 'integer',
        'jawaban_json' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
