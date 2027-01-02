<?php

namespace App\Http\Controllers;

use App\Models\Buletin;
use App\Models\Event;
use App\Models\Kabar;
use App\Models\Program;
use App\Models\TanyaUstadzQuestion;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    private const BASE_URL = 'https://alfutuh.my.id';

    public function index(): Response
    {
        $urls = [];
        $today = now()->toAtomString();

        // Halaman Statis Publik
        $staticPages = [
            ['loc' => '/', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => '/beranda', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => '/programs', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => '/kabar', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => '/event', 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => '/transparansi', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => '/doa-donatur', 'changefreq' => 'daily', 'priority' => '0.7'],
            ['loc' => '/islami/kajian', 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => '/islami/kajian/jadwal', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => '/islami/buletin', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => '/islami/tanya-ustadz', 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => '/islami/quran', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => '/islami/hadits', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => '/islami/zakat', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => '/islami/khutbah', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => '/islami/kultum', 'changefreq' => 'monthly', 'priority' => '0.6'],
        ];

        foreach ($staticPages as $page) {
            $urls[] = [
                'loc' => self::BASE_URL . $page['loc'],
                'lastmod' => $today,
                'changefreq' => $page['changefreq'],
                'priority' => $page['priority'],
            ];
        }

        // Program Donasi Aktif
        if (Schema::hasTable('programs')) {
            Program::query()
                ->where('is_active', true)
                ->select(['slug', 'updated_at'])
                ->orderBy('urutan')
                ->get()
                ->each(function (Program $program) use (&$urls) {
                    $urls[] = [
                        'loc' => self::BASE_URL . '/program/' . $program->slug,
                        'lastmod' => ($program->updated_at ?? now())->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                });
        }

        // Kabar / Berita Terbit
        if (Schema::hasTable('kabars')) {
            Kabar::query()
                ->where('is_published', true)
                ->select(['slug', 'tanggal', 'updated_at'])
                ->orderByDesc('tanggal')
                ->get()
                ->each(function (Kabar $kabar) use (&$urls) {
                    $urls[] = [
                        'loc' => self::BASE_URL . '/kabar/' . $kabar->slug,
                        'lastmod' => ($kabar->updated_at ?? $kabar->tanggal ?? now())->toAtomString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.7',
                    ];
                });
        }

        // Event Terbit
        if (Schema::hasTable('events')) {
            Event::query()
                ->where('is_published', true)
                ->select(['slug', 'updated_at'])
                ->orderByDesc('id')
                ->get()
                ->each(function (Event $event) use (&$urls) {
                    $urls[] = [
                        'loc' => self::BASE_URL . '/event/' . $event->slug,
                        'lastmod' => ($event->updated_at ?? now())->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];
                });
        }

        // Buletin Al Futuh Terbit
        if (Schema::hasTable('buletins')) {
            Buletin::query()
                ->published()
                ->select(['slug', 'tanggal_terbit', 'updated_at'])
                ->orderByDesc('tanggal_terbit')
                ->get()
                ->each(function (Buletin $buletin) use (&$urls) {
                    $urls[] = [
                        'loc' => self::BASE_URL . '/islami/buletin/' . $buletin->slug,
                        'lastmod' => ($buletin->updated_at ?? $buletin->tanggal_terbit ?? now())->toAtomString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.7',
                    ];
                });
        }

        // Tanya Ustadz (Sudah Dijawab & Publik)
        if (Schema::hasTable('tanya_ustadz_questions')) {
            TanyaUstadzQuestion::query()
                ->published()
                ->select(['slug', 'answered_at', 'updated_at'])
                ->orderByDesc('answered_at')
                ->get()
                ->each(function (TanyaUstadzQuestion $question) use (&$urls) {
                    $urls[] = [
                        'loc' => self::BASE_URL . '/islami/tanya-ustadz/' . $question->slug,
                        'lastmod' => ($question->updated_at ?? $question->answered_at ?? now())->toAtomString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.7',
                    ];
                });
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . $url['lastmod'] . "</lastmod>\n";
            $xml .= '    <changefreq>' . $url['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $url['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
