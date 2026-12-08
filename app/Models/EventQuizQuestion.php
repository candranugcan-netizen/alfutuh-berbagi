<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventQuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'pertanyaan',
        'pilihan_a',
        'pilihan_b',
        'pilihan_c',
        'pilihan_d',
        'pilihan_e',
        'jawaban_benar',
        'urutan',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function getOptionsAttribute(): array
    {
        $options = [
            'A' => $this->pilihan_a,
            'B' => $this->pilihan_b,
            'C' => $this->pilihan_c,
            'D' => $this->pilihan_d,
        ];

        if (!empty(trim((string) $this->pilihan_e))) {
            $options['E'] = $this->pilihan_e;
        }

        return $options;
    }
}
