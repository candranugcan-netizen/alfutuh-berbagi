<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KajianGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'caption',
        'foto_at',
        'is_published',
    ];

    protected $casts = [
        'foto_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function photos()
    {
        return $this->hasMany(KajianGalleryPhoto::class)->orderBy('urutan')->orderBy('id');
    }
}
