<?php

namespace App\Services;

class FuzzyMamdaniService
{
    private array $rules = [
        ['R', 'R', 'R', 'Tunda'],
        ['R', 'R', 'S', 'Tunda'],
        ['R', 'R', 'T', 'Tunda'],
        ['R', 'S', 'R', 'Tunda'],
        ['R', 'S', 'S', 'Tunda'],
        ['R', 'S', 'T', 'Pertimbangkan'],
        ['R', 'T', 'R', 'Tunda'],
        ['R', 'T', 'S', 'Pertimbangkan'],
        ['R', 'T', 'T', 'Pertimbangkan'],

        ['S', 'R', 'R', 'Tunda'],
        ['S', 'R', 'S', 'Tunda'],
        ['S', 'R', 'T', 'Pertimbangkan'],
        ['S', 'S', 'R', 'Pertimbangkan'],
        ['S', 'S', 'S', 'Pertimbangkan'],
        ['S', 'S', 'T', 'Pertimbangkan'],
        ['S', 'T', 'R', 'Pertimbangkan'],
        ['S', 'T', 'S', 'Pertimbangkan'],
        ['S', 'T', 'T', 'Beli Sekarang'],

        ['T', 'R', 'R', 'Pertimbangkan'],
        ['T', 'R', 'S', 'Pertimbangkan'],
        ['T', 'R', 'T', 'Pertimbangkan'],
        ['T', 'S', 'R', 'Pertimbangkan'],
        ['T', 'S', 'S', 'Pertimbangkan'],
        ['T', 'S', 'T', 'Beli Sekarang'],
        ['T', 'T', 'R', 'Beli Sekarang'],
        ['T', 'T', 'S', 'Beli Sekarang'],
        ['T', 'T', 'T', 'Beli Sekarang'],
    ];

    public function analyze(
        float $kebutuhan,
        float $urgensi,
        float $kemampuanKeuangan
    ): array {
        $input = [
            'kebutuhan' => $this->fuzzify($kebutuhan),
            'urgensi' => $this->fuzzify($urgensi),
            'kemampuan_keuangan' => $this->fuzzify($kemampuanKeuangan),
        ];

        // Interval centroid 0,01
        $step = 0.01;
        $totalSteps = (int) (100 / $step);

        $aggregated = array_fill(0, $totalSteps, 0.0);
        $firedRules = [];

        foreach ($this->rules as $index => $rule) {
            [$k, $u, $f, $output] = $rule;

            $strength = min(
                $input['kebutuhan'][$k],
                $input['urgensi'][$u],
                $input['kemampuan_keuangan'][$f]
            );

            if ($strength <= 0) {
                continue;
            }

            $firedRules[] = [
                'rule' => $index + 1,
                'kebutuhan' => $k,
                'urgensi' => $u,
                'kemampuan_keuangan' => $f,
                'output' => $output,
                'strength' => round($strength, 4),
            ];

            for ($i = 0; $i < $totalSteps; $i++) {
                $z = ($i + 0.5) * $step;

                $membership = $this->outputMembership($output, $z);
                $clipped = min($strength, $membership);

                $aggregated[$i] = max(
                    $aggregated[$i],
                    $clipped
                );
            }
        }

        // Defuzzifikasi menggunakan metode centroid
        $numerator = 0.0;
        $denominator = 0.0;

        for ($i = 0; $i < $totalSteps; $i++) {
            $z = ($i + 0.5) * $step;

            $numerator += $z * $aggregated[$i];
            $denominator += $aggregated[$i];
        }

        $nilaiPrioritas = $denominator > 0
            ? $numerator / $denominator
            : 0;

        return [
            'input' => [
                'kebutuhan' => $kebutuhan,
                'urgensi' => $urgensi,
                'kemampuan_keuangan' => $kemampuanKeuangan,
            ],
            'fuzzifikasi' => $input,
            'aturan_aktif' => $firedRules,
            'nilai_prioritas' => round($nilaiPrioritas, 2),
            'rekomendasi' => $this->classify($nilaiPrioritas),
        ];
    }

    private function fuzzify(float $value): array
    {
        return [
            'R' => $this->rendah($value),
            'S' => $this->sedang($value),
            'T' => $this->tinggi($value),
        ];
    }

    private function rendah(float $x): float
    {
        if ($x <= 25) {
            return 1.0;
        }

        if ($x < 50) {
            return (50 - $x) / 25;
        }

        return 0.0;
    }

    private function sedang(float $x): float
    {
        if ($x <= 25 || $x >= 75) {
            return 0.0;
        }

        if ($x <= 50) {
            return ($x - 25) / 25;
        }

        return (75 - $x) / 25;
    }

    private function tinggi(float $x): float
    {
        if ($x <= 50) {
            return 0.0;
        }

        if ($x < 75) {
            return ($x - 50) / 25;
        }

        return 1.0;
    }

    private function outputMembership(
        string $kategori,
        float $z
    ): float {
        return match ($kategori) {
            'Tunda' => $this->rendah($z),
            'Pertimbangkan' => $this->sedang($z),
            'Beli Sekarang' => $this->tinggi($z),
            default => 0.0,
        };
    }

    private function classify(float $nilai): string
    {
        if ($nilai < 40) {
            return 'Tunda';
        }

        if ($nilai < 65) {
            return 'Pertimbangkan';
        }

        return 'Beli Sekarang';
    }
}
