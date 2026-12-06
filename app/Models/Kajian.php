<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kajian extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis',
        'judul',
        'pemateri',
        'tanggal',
        'waktu',
        'lokasi',
        'link_media',
        'durasi',
        'rangkuman',
        'file_pdf',
        'is_published',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'is_published' => 'boolean',
    ];

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis) {
            'jadwal' => 'Jadwal Kajian',
            'rekaman' => 'Rekaman Kajian',
            'rangkuman' => 'Rangkuman Kajian',
            default => ucfirst($this->jenis),
        };
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (!$this->link_media) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/|youtube\.com/live/)([A-Za-z0-9_-]{11})~', $this->link_media, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }

    public function getPdfUrlAttribute(): ?string
    {
        return $this->file_pdf ? asset('storage/' . $this->file_pdf) : null;
    }
}
