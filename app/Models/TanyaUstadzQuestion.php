<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TanyaUstadzQuestion extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_ANSWERED = 'answered';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'category_id',
        'slug',
        'judul',
        'pertanyaan',
        'jawaban',
        'ustadz_penjawab',
        'status',
        'is_published',
        'catatan_admin',
        'approved_at',
        'answered_at',
        'user_read_at',
        'views_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'approved_at' => 'datetime',
        'answered_at' => 'datetime',
        'user_read_at' => 'datetime',
        'views_count' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(TanyaUstadzCategory::class, 'category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_ANSWERED)
            ->where('is_published', true)
            ->whereNotNull('jawaban');
    }

    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        $keyword = trim($keyword);
        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
              ->orWhere('pertanyaan', 'like', "%{$keyword}%")
              ->orWhere('jawaban', 'like', "%{$keyword}%")
              ->orWhere('ustadz_penjawab', 'like', "%{$keyword}%");
        });
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Kurasi',
            self::STATUS_APPROVED => 'Menunggu Jawaban Ustadz',
            self::STATUS_ANSWERED => $this->is_published ? 'Sudah Dijawab (Publik)' : 'Sudah Dijawab (Arsip)',
            self::STATUS_REJECTED => 'Ditolak',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-50 text-amber-800 border-amber-200',
            self::STATUS_APPROVED => 'bg-sky-50 text-sky-800 border-sky-200',
            self::STATUS_ANSWERED => $this->is_published
                ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                : 'bg-slate-100 text-slate-700 border-slate-200',
            self::STATUS_REJECTED => 'bg-rose-50 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public static function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($judul, 120, ''));
        if ($base === '') {
            $base = 'pertanyaan';
        }

        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Ekstrak kata kunci bermakna bahasa Indonesia untuk pencarian rekomendasi serupa.
     *
     * @return list<string>
     */
    public static function extractKeywords(string $text): array
    {
        $stopwords = [
            'apa', 'apakah', 'bagaimana', 'mengapa', 'kenapa', 'kapan', 'dimana', 'siapa',
            'yang', 'dan', 'atau', 'dengan', 'untuk', 'pada', 'dari', 'ke', 'di', 'se',
            'saya', 'aku', 'kami', 'kita', 'anda', 'kamu', 'dia', 'mereka', 'nya',
            'ini', 'itu', 'tersebut', 'bisa', 'boleh', 'tidak', 'bukan', 'belum', 'sudah',
            'akan', 'sedang', 'harus', 'wajib', 'jika', 'kalau', 'bila', 'karena', 'sebab',
            'dalam', 'tentang', 'mengenai', 'adalah', 'ialah', 'yaitu', 'yakni', 'juga',
            'lagi', 'saja', 'hanya', 'masih', 'sangat', 'lebih', 'paling', 'ada', 'jadi',
            'assalamualaikum', 'warahmatullahi', 'wabarakatuh', 'ustadz', 'ustad', 'pak',
            'bu', 'izin', 'bertanya', 'tanya', 'mohon', 'penjelasannya', 'penjelasan',
            'terima', 'kasih', 'hukumnya', 'hukum', 'islam', 'dalil', 'allah', 'nabi',
            'seperti', 'agar', 'supaya', 'tapi', 'tetapi', 'namun', 'serta', 'maupun',
        ];

        $normalized = Str::lower(preg_replace('/[^a-zA-Z0-9\s]+/u', ' ', $text) ?? '');
        $tokens = preg_split('/\s+/', trim($normalized)) ?: [];

        $keywords = [];
        foreach ($tokens as $token) {
            if (strlen($token) < 3) {
                continue;
            }
            if (in_array($token, $stopwords, true)) {
                continue;
            }
            if (!in_array($token, $keywords, true)) {
                $keywords[] = $token;
            }
            if (count($keywords) >= 8) {
                break;
            }
        }

        return $keywords;
    }
}
