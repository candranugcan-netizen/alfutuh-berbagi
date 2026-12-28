<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Buletin extends Model
{
    use HasFactory;

    public const PERIODE_PEKANAN = 'pekanan';
    public const PERIODE_BULANAN = 'bulanan';

    public const SUMBER_UPLOAD = 'upload';
    public const SUMBER_TEMPLATE = 'template';

    protected $fillable = [
        'judul',
        'slug',
        'edisi',
        'periode',
        'tanggal_terbit',
        'penulis',
        'kategori',
        'ringkasan',
        'konten',
        'cover_image',
        'file_pdf',
        'sumber',
        'is_published',
        'views_count',
        'downloads_count',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'is_published' => 'boolean',
        'views_count' => 'integer',
        'downloads_count' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        $keyword = trim($keyword);
        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
              ->orWhere('edisi', 'like', "%{$keyword}%")
              ->orWhere('penulis', 'like', "%{$keyword}%")
              ->orWhere('kategori', 'like', "%{$keyword}%")
              ->orWhere('ringkasan', 'like', "%{$keyword}%")
              ->orWhere('konten', 'like', "%{$keyword}%");
        });
    }

    public function getPeriodeLabelAttribute(): string
    {
        return $this->periode === self::PERIODE_BULANAN ? 'Bulanan' : 'Pekanan';
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }

    public function getPdfUrlAttribute(): ?string
    {
        return $this->file_pdf ? asset('storage/' . $this->file_pdf) : null;
    }

    public function getDownloadFilenameAttribute(): string
    {
        $base = Str::slug($this->judul . ($this->edisi ? '-' . $this->edisi : ''));
        return ($base ?: 'buletin-al-futuh') . '.pdf';
    }

    /**
     * Parsing konten teks polos/markdown ringan menjadi blok terstruktur untuk template PDF & mode baca web.
     *
     * @return list<array{type: string, text: string}>
     */
    public static function parseContentBlocks(?string $content): array
    {
        $content = str_replace(["\r\n", "\r"], "\n", trim((string) $content));
        if ($content === '') {
            return [];
        }

        $rawParagraphs = preg_split("/\n{2,}/", $content) ?: [];
        $blocks = [];

        foreach ($rawParagraphs as $raw) {
            $trimmed = trim($raw);
            if ($trimmed === '') {
                continue;
            }

            if (preg_match('/^#{1,3}\s+(.+)$/', $trimmed, $m)) {
                $blocks[] = ['type' => 'heading', 'text' => trim($m[1])];
                continue;
            }

            if (str_starts_with($trimmed, '>')) {
                $quote = preg_replace('/^>\s?/m', '', $trimmed) ?? $trimmed;
                $blocks[] = ['type' => 'quote', 'text' => trim($quote)];
                continue;
            }

            $lines = explode("\n", $trimmed);
            $allBullets = count($lines) > 0 && collect($lines)->every(fn ($l) => (bool) preg_match('/^[-*•]\s+/', trim($l)));
            if ($allBullets) {
                foreach ($lines as $line) {
                    $blocks[] = ['type' => 'bullet', 'text' => trim(preg_replace('/^[-*•]\s+/', '', trim($line)) ?? '')];
                }
                continue;
            }

            $blocks[] = ['type' => 'paragraph', 'text' => $trimmed];
        }

        return $blocks;
    }

    public static function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($judul, 120, ''));
        if ($base === '') {
            $base = 'buletin';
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
}
