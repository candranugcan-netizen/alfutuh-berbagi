<?php

namespace App\Support;

use Carbon\Carbon;
use IntlDateFormatter;

class HijriDate
{
    /**
     * Daftar nama bulan Hijriah dalam Bahasa Indonesia.
     *
     * @var array<int, string>
     */
    private const MONTHS = [
        1 => 'Muharram',
        2 => 'Shafar',
        3 => 'Rabiul Awal',
        4 => 'Rabiul Akhir',
        5 => 'Jumadil Awal',
        6 => 'Jumadil Akhir',
        7 => 'Rajab',
        8 => "Sya'ban",
        9 => 'Ramadhan',
        10 => 'Syawal',
        11 => 'Dzulqadah',
        12 => 'Dzulhijjah',
    ];

    /**
     * Konversi tanggal Masehi menjadi array [day, month, month_name, year].
     * Menggunakan konversi Gregorian ke Julian Day ke Kalender Islam (Tabular/Kuwaiti)
     * agar selalu berjalan stabil di seluruh server PHP tanpa bergantung pada ekstensi intl.
     *
     * @return array{day: int, month: int, month_name: string, year: int}
     */
    public static function fromGregorian(Carbon|string|null $date): array
    {
        $carbon = $date instanceof Carbon
            ? $date->copy()
            : Carbon::parse($date ?: now());

        $day = (int) $carbon->day;
        $month = (int) $carbon->month;
        $year = (int) $carbon->year;

        // Coba IntlDateFormatter terlebih dahulu bila tersedia (islamic-umalqura)
        if (class_exists(IntlDateFormatter::class)) {
            try {
                $formatter = new IntlDateFormatter(
                    'en_US@calendar=islamic-umalqura',
                    IntlDateFormatter::NONE,
                    IntlDateFormatter::NONE,
                    $carbon->getTimezone()->getName(),
                    IntlDateFormatter::TRADITIONAL,
                    'd-M-y'
                );
                $formatted = $formatter->format($carbon->getTimestamp());
                if (is_string($formatted) && preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', trim($formatted), $m)) {
                    $hDay = (int) $m[1];
                    $hMonth = (int) $m[2];
                    $hYear = (int) $m[3];
                    if ($hMonth >= 1 && $hMonth <= 12) {
                        return [
                            'day' => $hDay,
                            'month' => $hMonth,
                            'month_name' => self::MONTHS[$hMonth],
                            'year' => $hYear,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Fallback ke algoritma tabular di bawah
            }
        }

        // Konversi Gregorian -> Julian Day Number
        $a = intdiv(14 - $month, 12);
        $y = $year + 4800 - $a;
        $m = $month + 12 * $a - 3;
        $jd = $day
            + intdiv(153 * $m + 2, 5)
            + 365 * $y
            + intdiv($y, 4)
            - intdiv($y, 100)
            + intdiv($y, 400)
            - 32045;

        // Konversi Julian Day Number -> Kalender Islam (algoritma Kuwaiti)
        $l = $jd - 1948440 + 10632;
        $n = intdiv($l - 1, 10631);
        $l = $l - 10631 * $n + 354;
        $j = (intdiv(10985 - $l, 5316)) * (intdiv(50 * $l, 17719))
            + (intdiv($l, 5670)) * (intdiv(43 * $l, 15238));
        $l = $l
            - (intdiv(30 - $j, 15)) * (intdiv(17719 * $j, 50))
            - (intdiv($j, 16)) * (intdiv(15238 * $j, 43))
            + 29;
        $hMonth = intdiv(24 * $l, 709);
        $hDay = $l - intdiv(709 * $hMonth, 24);
        $hYear = 30 * $n + $j - 30;

        $hMonth = max(1, min(12, $hMonth));

        return [
            'day' => $hDay,
            'month' => $hMonth,
            'month_name' => self::MONTHS[$hMonth],
            'year' => $hYear,
        ];
    }

    /**
     * Format lengkap tanggal Hijriah, misal: "18 Rajab 1448 H"
     */
    public static function formatFull(Carbon|string|null $date): string
    {
        $h = self::fromGregorian($date);
        return "{$h['day']} {$h['month_name']} {$h['year']} H";
    }

    /**
     * Format bulan & tahun Hijriah, misal: "Rajab 1448 H"
     */
    public static function formatMonthYear(Carbon|string|null $date): string
    {
        $h = self::fromGregorian($date);
        return "{$h['month_name']} {$h['year']} H";
    }

    /**
     * Format otomatis label edisi buletin, misal: "Edisi #01 · Desember 2026 / Rajab 1448 H"
     */
    public static function formatEdition(int $sequence, Carbon|string|null $date): string
    {
        $carbon = $date instanceof Carbon
            ? $date->copy()
            : Carbon::parse($date ?: now());
        $carbon->locale('id');

        $seq = str_pad((string) max(1, $sequence), 2, '0', STR_PAD_LEFT);
        $masehi = $carbon->translatedFormat('F Y');
        $hijriah = self::formatMonthYear($carbon);

        return "Edisi #{$seq} · {$masehi} / {$hijriah}";
    }
}
