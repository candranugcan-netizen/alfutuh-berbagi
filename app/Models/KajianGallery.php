<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KajianGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'foto',
        'fotos',
        'tanggal',
        'lokasi',
        'caption',
        'is_published',
        'likes_count',
        'views_count',
    ];

    protected $casts = [
        'fotos' => 'array',
        'tanggal' => 'date',
        'is_published' => 'boolean',
        'likes_count' => 'integer',
        'views_count' => 'integer',
    ];

    public function getFotoUrlAttribute(): string
    {
        return asset('storage/' . $this->foto);
    }

    public function getAllFotoPathsAttribute(): array
    {
        $paths = is_array($this->fotos) ? array_values(array_filter($this->fotos)) : [];
        if (empty($paths) && $this->foto) {
            $paths = [$this->foto];
        }

        return $paths;
    }

    public function getAllFotoUrlsAttribute(): array
    {
        return array_map(fn (string $path) => asset('storage/' . $path), $this->all_foto_paths);
    }

    public function getPhotoCountAttribute(): int
    {
        return count($this->all_foto_paths);
    }
}
