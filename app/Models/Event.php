<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'poster',
        'pemateri',
        'tanggal',
        'waktu',
        'lokasi',
        'deskripsi',
        'kuota',
        'is_registration_open',
        'has_quiz',
        'quiz_token',
        'registration_closed_at',
        'is_published',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'kuota' => 'integer',
        'is_registration_open' => 'boolean',
        'has_quiz' => 'boolean',
        'registration_closed_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function sponsors()
    {
        return $this->hasMany(EventSponsor::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function quizQuestions()
    {
        return $this->hasMany(EventQuizQuestion::class)->orderBy('urutan')->orderBy('id');
    }

    public function quizAttempts()
    {
        return $this->hasMany(EventQuizAttempt::class)->latest();
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster ? asset('storage/' . $this->poster) : null;
    }

    public function getIsQuotaFullAttribute(): bool
    {
        if (!$this->kuota) {
            return false;
        }
        $count = $this->registrations_count ?? $this->registrations()->count();
        return $count >= $this->kuota;
    }

    public function getIsRegistrationExpiredAttribute(): bool
    {
        if (!$this->registration_closed_at) {
            return false;
        }
        return now()->greaterThanOrEqualTo($this->registration_closed_at);
    }

    public function getEventStartIsoAttribute(): ?string
    {
        if (!$this->tanggal) {
            return null;
        }

        $dateStr = $this->tanggal->format('Y-m-d');
        $timeStr = '00:00:00';

        if ($this->waktu && preg_match('/(\d{1,2})[:.](\d{2})/', $this->waktu, $m)) {
            $hour = str_pad((string) min(23, (int) $m[1]), 2, '0', STR_PAD_LEFT);
            $minute = str_pad((string) min(59, (int) $m[2]), 2, '0', STR_PAD_LEFT);
            $timeStr = "{$hour}:{$minute}:00";
        }

        return \Carbon\Carbon::parse("{$dateStr} {$timeStr}", config('app.timezone', 'Asia/Jakarta'))->toIso8601String();
    }
}
