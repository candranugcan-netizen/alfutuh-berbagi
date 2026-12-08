<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'kode_pendaftaran',
        'nama_lengkap',
        'no_hp',
        'alamat',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
