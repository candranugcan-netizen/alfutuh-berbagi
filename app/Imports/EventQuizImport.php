<?php

namespace App\Imports;

use App\Models\EventQuizQuestion;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class EventQuizImport implements ToCollection
{
    public int $importedCount = 0;
    public int $skippedCount = 0;

    public function __construct(
        protected int $eventId,
        protected int $startingOrder = 1
    ) {}

    public function collection(Collection $rows): void
    {
        $order = $this->startingOrder;

        foreach ($rows as $index => $row) {
            $values = $row->values()->toArray();
            $pertanyaan = trim((string) ($values[0] ?? ''));
            $a = trim((string) ($values[1] ?? ''));
            $b = trim((string) ($values[2] ?? ''));
            $c = trim((string) ($values[3] ?? ''));
            $d = trim((string) ($values[4] ?? ''));
            $e = trim((string) ($values[5] ?? ''));
            $jawaban = strtoupper(trim((string) ($values[6] ?? '')));

            // Lewati baris header
            if ($index === 0 && strtolower($pertanyaan) === 'pertanyaan') {
                continue;
            }

            // Lewati baris kosong
            if ($pertanyaan === '' && $a === '' && $b === '' && $c === '' && $d === '') {
                continue;
            }

            $validAnswers = ['A', 'B', 'C', 'D', 'E'];
            if (
                $pertanyaan === '' ||
                $a === '' ||
                $b === '' ||
                $c === '' ||
                $d === '' ||
                !in_array($jawaban, $validAnswers, true) ||
                ($jawaban === 'E' && $e === '')
            ) {
                $this->skippedCount++;
                continue;
            }

            EventQuizQuestion::create([
                'event_id' => $this->eventId,
                'pertanyaan' => $pertanyaan,
                'pilihan_a' => $a,
                'pilihan_b' => $b,
                'pilihan_c' => $c,
                'pilihan_d' => $d,
                'pilihan_e' => $e !== '' ? $e : null,
                'jawaban_benar' => $jawaban,
                'urutan' => $order++,
            ]);

            $this->importedCount++;
        }
    }
}
