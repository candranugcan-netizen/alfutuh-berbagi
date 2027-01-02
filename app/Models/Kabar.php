<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kabar extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'foto',
        'foto_2',
        'foto_3',
        'penulis',
        'tanggal',
        'is_published',
        'views_count',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'is_published' => 'boolean',
        'views_count' => 'integer',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
