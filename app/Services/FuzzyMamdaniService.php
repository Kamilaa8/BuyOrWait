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

    private const CENTROID_STEP = 0.1;
    private const CHART_STEP = 1.0;

    /** @var array<int, array<string, mixed>> */
    private array $lastFiredRules = [];

    public function analyze(
        float $kebutuhan,
        float $urgensi,
        float $kemampuanKeuangan
    ): array {
        $fuzzifikasi = [
            'kebutuhan' => $this->fuzzify($kebutuhan),
            'urgensi' => $this->fuzzify($urgensi),
            'kemampuan_keuangan' => $this->fuzzify($kemampuanKeuangan),
        ];

        $firedRules = $this->evaluateRules($fuzzifikasi);
        $this->lastFiredRules = $firedRules;

        $implications = $this->implicate($firedRules, self::CENTROID_STEP);
        $pointCount = (int) round(100 / self::CENTROID_STEP) + 1;
        $aggregated = $this->aggregate($implications, $pointCount);
        $defuzzifikasi = $this->defuzzifyCentroid($firedRules);

        $nilaiPrioritas = $defuzzifikasi['nilai_prioritas'];
        $rekomendasi = $this->classify($nilaiPrioritas);

        $ringkasan = $this->buildRecommendationDetail(
            $nilaiPrioritas,
            $rekomendasi,
            $kemampuanKeuangan,
            $defuzzifikasi['derajat_keanggotaan_output']
        );

        $chartData = $this->buildChartData(
            $firedRules,
            $nilaiPrioritas,
            $aggregated,
            self::CENTROID_STEP
        );

        return [
            'input' => [
                'kebutuhan' => $kebutuhan,
                'urgensi' => $urgensi,
                'kemampuan_keuangan' => $kemampuanKeuangan,
            ],
            'fuzzifikasi' => $fuzzifikasi,
            'aturan_aktif' => array_map(
                static fn (array $item): array => [
                    'rule' => $item['rule'],
                    'kebutuhan' => $item['kebutuhan'],
                    'urgensi' => $item['urgensi'],
                    'kemampuan_keuangan' => $item['kemampuan_keuangan'],
                    'output' => $item['output'],
                    'strength' => $item['strength'],
                ],
                $firedRules
            ),
            'implikasi' => [
                'jumlah_aturan_aktif' => count($firedRules),
                'ringkasan_kategori' => $this->summarizeImplicationsByCategory($firedRules),
                'detail_aturan' => array_map(
                    static fn (array $item): array => [
                        'rule' => $item['rule'],
                        'output' => $item['output'],
                        'alpha' => $item['strength'],
                    ],
                    $firedRules
                ),
            ],
            'agregasi' => [
                'operator' => 'MAX',
                'domain' => [0, 100],
                'nilai_maksimum' => !empty($aggregated)
                    ? round(max($aggregated), 4)
                    : 0.0,
                'titik_sampel' => $chartData['labels'],
                'kurva' => $chartData['aggregation_curve'],
            ],
            'defuzzifikasi' => $defuzzifikasi,
            'nilai_prioritas' => $nilaiPrioritas,
            'rekomendasi' => $rekomendasi,
            'ringkasan_rekomendasi' => $ringkasan,
            'chart_data' => $chartData,
        ];
    }

    private function evaluateRules(array $fuzzifikasi): array
    {
        $firedRules = [];

        foreach ($this->rules as $index => $rule) {
            [$k, $u, $f, $output] = $rule;

            $alpha = min(
                $fuzzifikasi['kebutuhan'][$k],
                $fuzzifikasi['urgensi'][$u],
                $fuzzifikasi['kemampuan_keuangan'][$f]
            );

            if ($alpha <= 0.0) {
                continue;
            }

            $firedRules[] = [
                'rule' => $index + 1,
                'kebutuhan' => $k,
                'urgensi' => $u,
                'kemampuan_keuangan' => $f,
                'output' => $output,
                'alpha' => $alpha,
                'strength' => round($alpha, 4),
            ];
        }

        return $firedRules;
    }

    private function implicate(array $firedRules, float $step): array
    {
        $pointCount = (int) round(100 / $step) + 1;
        $implications = [];

        foreach ($firedRules as $rule) {
            $curve = [];

            for ($i = 0; $i < $pointCount; $i++) {
                $z = $i * $step;

                $curve[$i] = min(
                    $rule['alpha'],
                    $this->outputMembership($rule['output'], $z)
                );
            }

            $implications[] = [
                'rule' => $rule['rule'],
                'output' => $rule['output'],
                'alpha' => $rule['alpha'],
                'curve' => $curve,
            ];
        }

        return $implications;
    }

    private function aggregate(array $implications, int $pointCount): array
    {
        $aggregated = array_fill(0, $pointCount, 0.0);

        foreach ($implications as $implication) {
            foreach ($implication['curve'] as $i => $value) {
                if ($value > $aggregated[$i]) {
                    $aggregated[$i] = $value;
                }
            }
        }

        return $aggregated;
    }

    private function defuzzifyCentroid(array $firedRules): array
    {
        $breakpoints = [0.0, 25.0, 50.0, 75.0, 100.0];

        foreach ($firedRules as $rule) {
            $alpha = (float) $rule['alpha'];

            if ($alpha <= 0.0 || $alpha >= 1.0) {
                continue;
            }

            $breakpoints[] = 25.0 + (25.0 * $alpha);
            $breakpoints[] = 75.0 - (25.0 * $alpha);
            $breakpoints[] = 50.0 + (25.0 * $alpha);
            $breakpoints[] = 50.0 - (25.0 * $alpha);
        }

        $breakpoints[] = 37.5;
        $breakpoints[] = 62.5;

        sort($breakpoints);

        $uniquePoints = [];

        foreach ($breakpoints as $pt) {
            if ($pt < 0.0 || $pt > 100.0) {
                continue;
            }

            if (
                empty($uniquePoints) ||
                abs($pt - end($uniquePoints)) > 1e-9
            ) {
                $uniquePoints[] = $pt;
            }
        }

        $numerator = 0.0;
        $denominator = 0.0;

        for ($i = 0; $i < count($uniquePoints) - 1; $i++) {
            $a = $uniquePoints[$i];
            $b = $uniquePoints[$i + 1];

            if ($b - $a <= 1e-12) {
                continue;
            }

            $muA = $this->aggregatedMembershipAt($firedRules, $a);
            $muB = $this->aggregatedMembershipAt($firedRules, $b);

            $slope = ($muB - $muA) / ($b - $a);
            $intercept = $muA - ($slope * $a);

            $area = ($slope / 2.0) * (($b ** 2) - ($a ** 2))
                + $intercept * ($b - $a);

            $moment = ($slope / 3.0) * (($b ** 3) - ($a ** 3))
                + ($intercept / 2.0) * (($b ** 2) - ($a ** 2));

            $denominator += $area;
            $numerator += $moment;
        }

        $rawCentroid = $denominator > 0.0
            ? max(0.0, min(100.0, $numerator / $denominator))
            : 0.0;

        $nilaiPrioritas = round($rawCentroid, 2);

        return [
            'metode' => 'Centroid (Center of Area)',
            'pendekatan_numerik' => 'Integral Analitik Per Segmen',
            'pembilang' => round($numerator, 4),
            'penyebut' => round($denominator, 4),
            'nilai_prioritas_raw' => round($rawCentroid, 6),
            'nilai_prioritas' => $nilaiPrioritas,
            'derajat_keanggotaan_output' => [
                'Tunda' => round(
                    $this->outputMembership('Tunda', $rawCentroid),
                    4
                ),
                'Pertimbangkan' => round(
                    $this->outputMembership('Pertimbangkan', $rawCentroid),
                    4
                ),
                'Beli Sekarang' => round(
                    $this->outputMembership('Beli Sekarang', $rawCentroid),
                    4
                ),
            ],
        ];
    }

    private function aggregatedMembershipAt(
        array $firedRules,
        float $z
    ): float {
        $maxMu = 0.0;

        foreach ($firedRules as $rule) {
            $mu = min(
                (float) $rule['alpha'],
                $this->outputMembership((string) $rule['output'], $z)
            );

            if ($mu > $maxMu) {
                $maxMu = $mu;
            }
        }

        return $maxMu;
    }

    private function summarizeImplicationsByCategory(
        array $firedRules
    ): array {
        $summary = [
            'Tunda' => 0.0,
            'Pertimbangkan' => 0.0,
            'Beli Sekarang' => 0.0,
        ];

        foreach ($firedRules as $rule) {
            $cat = $rule['output'];

            if ($rule['alpha'] > $summary[$cat]) {
                $summary[$cat] = $rule['alpha'];
            }
        }

        return array_map(
            static fn (float $v): float => round($v, 4),
            $summary
        );
    }

    private function buildRecommendationDetail(
        float $nilaiPrioritas,
        string $rekomendasi,
        float $kemampuanKeuangan,
        array $outputDegrees
    ): array {
        $penjelasan = match ($rekomendasi) {
            'Beli Sekarang' => 'Berdasarkan kombinasi tingkat kebutuhan, urgensi, dan kondisi keuangan, pembelian barang ini memiliki prioritas tinggi (skor ' . number_format($nilaiPrioritas, 2) . '/100) sehingga layak untuk segera dibeli.',
            'Pertimbangkan' => 'Pembelian barang ini berada pada prioritas menengah (skor ' . number_format($nilaiPrioritas, 2) . '/100). Sebaiknya evaluasi ulang manfaat dan timing pembelian sebelum memutuskan.',
            default => 'Pembelian barang ini masih memiliki prioritas rendah (skor ' . number_format($nilaiPrioritas, 2) . '/100), sehingga lebih bijak untuk ditunda terlebih dahulu.',
        };

        $keuanganRendah = $kemampuanKeuangan < 50.0;

        $peringatanKeuangan = $keuanganRendah
            ? 'Perhatian: Skor kemampuan keuangan Anda tergolong rendah (' . number_format($kemampuanKeuangan, 0) . '/100). Pastikan ketersediaan dana dan pos anggaran darurat tetap aman sebelum melakukan pembelian.'
            : null;

        return [
            'penjelasan' => $penjelasan,
            'keuangan_rendah' => $keuanganRendah,
            'peringatan_keuangan' => $peringatanKeuangan,
            'derajat_keanggotaan_output' => $outputDegrees,
            'catatan' => 'Rekomendasi ini merupakan alat bantu pengambilan keputusan berbasis Fuzzy Mamdani, bukan instruksi mutlak.',
        ];
    }

    private function buildChartData(
        array $firedRules,
        float $nilaiPrioritas,
        array $aggregated,
        float $centroidStep
    ): array {
        $labels = [];
        $rendahCurve = [];
        $sedangCurve = [];
        $tinggiCurve = [];
        $aggregationCurve = [];

        $chartPoints = (int) round(100 / self::CHART_STEP) + 1;
        $stride = (int) round(self::CHART_STEP / $centroidStep);

        for ($i = 0; $i < $chartPoints; $i++) {
            $z = (float) ($i * self::CHART_STEP);

            $labels[] = $z;
            $rendahCurve[] = round($this->rendah($z), 4);
            $sedangCurve[] = round($this->sedang($z), 4);
            $tinggiCurve[] = round($this->tinggi($z), 4);

            $aggIdx = min(
                count($aggregated) - 1,
                $i * $stride
            );

            $aggregationCurve[] = round(
                $aggregated[$aggIdx] ?? 0.0,
                4
            );
        }

        $implicationCurves = [];

        foreach ($firedRules as $rule) {
            $data = [];

            foreach ($labels as $z) {
                $data[] = round(
                    min(
                        $rule['alpha'],
                        $this->outputMembership($rule['output'], $z)
                    ),
                    4
                );
            }

            $implicationCurves[] = [
                'rule' => $rule['rule'],
                'label' => 'Aturan #' . $rule['rule'] . ' (' . $rule['output'] . ', α=' . $rule['strength'] . ')',
                'output' => $rule['output'],
                'alpha' => $rule['strength'],
                'data' => $data,
            ];
        }

        return [
            'labels' => $labels,
            'input_membership' => [
                'rendah' => $rendahCurve,
                'sedang' => $sedangCurve,
                'tinggi' => $tinggiCurve,
            ],
            'output_membership' => [
                'tunda' => $rendahCurve,
                'pertimbangkan' => $sedangCurve,
                'beli_sekarang' => $tinggiCurve,
            ],
            'implication_curves' => $implicationCurves,
            'aggregation_curve' => $aggregationCurve,
            'centroid' => [
                'x' => $nilaiPrioritas,
                'y' => round(
                    $this->aggregatedMembershipAt(
                        $firedRules,
                        $nilaiPrioritas
                    ),
                    4
                ),
            ],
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
