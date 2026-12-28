<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KajianGalleryPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'kajian_gallery_id',
        'path',
        'urutan',
    ];

    public function gallery()
    {
        return $this->belongsTo(KajianGallery::class, 'kajian_gallery_id');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
