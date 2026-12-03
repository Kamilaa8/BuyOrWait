<?php

namespace Tests\Unit;

use App\Services\FuzzyMamdaniService;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class FuzzyMamdaniServiceTest extends TestCase
{
    private FuzzyMamdaniService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FuzzyMamdaniService();
    }

    public function test_scenario_01_all_inputs_zero_returns_tunda(): void
    {
        $result = $this->service->analyze(0, 0, 0);

        $this->assertEqualsWithDelta(19.44, $result['nilai_prioritas'], 0.02);
        $this->assertSame('Tunda', $result['rekomendasi']);
        $this->assertCount(1, $result['aturan_aktif']);
        $this->assertSame(1, $result['aturan_aktif'][0]['rule']);
        $this->assertTrue($result['ringkasan_rekomendasi']['keuangan_rendah']);
        $this->assertNotNull($result['ringkasan_rekomendasi']['peringatan_keuangan']);
    }

    public function test_scenario_02_all_inputs_fifty_returns_pertimbangkan(): void
    {
        $result = $this->service->analyze(50, 50, 50);

        $this->assertEqualsWithDelta(50.00, $result['nilai_prioritas'], 0.01);
        $this->assertSame('Pertimbangkan', $result['rekomendasi']);
        $this->assertCount(1, $result['aturan_aktif']);
        $this->assertSame(14, $result['aturan_aktif'][0]['rule']);
        $this->assertFalse($result['ringkasan_rekomendasi']['keuangan_rendah']);
    }

    public function test_scenario_03_all_inputs_hundred_returns_beli_sekarang(): void
    {
        $result = $this->service->analyze(100, 100, 100);

        $this->assertEqualsWithDelta(80.56, $result['nilai_prioritas'], 0.02);
        $this->assertSame('Beli Sekarang', $result['rekomendasi']);
        $this->assertCount(1, $result['aturan_aktif']);
        $this->assertSame(27, $result['aturan_aktif'][0]['rule']);
    }

    public function test_scenario_04_boundary_points_25_and_75(): void
    {
        $lowBoundary = $this->service->analyze(25, 25, 25);
        $this->assertEqualsWithDelta(19.44, $lowBoundary['nilai_prioritas'], 0.02);
        $this->assertSame('Tunda', $lowBoundary['rekomendasi']);

        $highBoundary = $this->service->analyze(75, 75, 75);
        $this->assertEqualsWithDelta(80.56, $highBoundary['nilai_prioritas'], 0.02);
        $this->assertSame('Beli Sekarang', $highBoundary['rekomendasi']);

        $mixedBoundary = $this->service->analyze(25, 50, 75);
        $this->assertEqualsWithDelta(50.00, $mixedBoundary['nilai_prioritas'], 0.01);
        $this->assertSame('Pertimbangkan', $mixedBoundary['rekomendasi']);
    }

    public function test_scenario_05_high_need_and_urgency_with_low_finance_includes_warning(): void
    {
        $result = $this->service->analyze(90, 90, 10);

        $this->assertEqualsWithDelta(80.56, $result['nilai_prioritas'], 0.02);
        $this->assertSame('Beli Sekarang', $result['rekomendasi']);
        $this->assertTrue($result['ringkasan_rekomendasi']['keuangan_rendah']);
        $this->assertNotNull($result['ringkasan_rekomendasi']['peringatan_keuangan']);
    }

    public function test_scenario_06_overlap_area_uses_max_aggregation_and_valid_centroid(): void
    {
        $result = $this->service->analyze(40, 60, 35);

        $this->assertGreaterThan(1, count($result['aturan_aktif']));
        $this->assertGreaterThanOrEqual(0.0, $result['nilai_prioritas']);
        $this->assertLessThanOrEqual(100.0, $result['nilai_prioritas']);
        $this->assertSame('MAX', $result['agregasi']['operator']);
        $this->assertLessThanOrEqual(1.0, $result['agregasi']['nilai_maksimum']);
        $this->assertGreaterThan(0.0, $result['defuzzifikasi']['penyebut']);
    }

    public function test_scenario_07_low_need_medium_urgency_high_finance(): void
    {
        $result = $this->service->analyze(20, 50, 80);

        $this->assertEqualsWithDelta(50.00, $result['nilai_prioritas'], 0.01);
        $this->assertSame('Pertimbangkan', $result['rekomendasi']);
    }

    public function test_scenario_08_medium_need_high_urgency_high_finance(): void
    {
        $result = $this->service->analyze(50, 80, 80);

        $this->assertEqualsWithDelta(80.56, $result['nilai_prioritas'], 0.02);
        $this->assertSame('Beli Sekarang', $result['rekomendasi']);
    }

    public function test_scenario_09_multi_overlap_inputs_produce_consistent_chart_data(): void
    {
        $result = $this->service->analyze(35, 65, 45);

        $this->assertCount(101, $result['chart_data']['labels']);
        $this->assertCount(101, $result['chart_data']['aggregation_curve']);
        $this->assertCount(
            count($result['aturan_aktif']),
            $result['chart_data']['implication_curves']
        );
        $this->assertEquals(
            $result['nilai_prioritas'],
            $result['chart_data']['centroid']['x']
        );
    }

    public function test_scenario_10_defuzzify_centroid_guards_against_division_by_zero(): void
    {
        $method = new ReflectionMethod(FuzzyMamdaniService::class, 'defuzzifyCentroid');

        $zeroCurve = array_fill(0, 1001, 0.0);
        $output = $method->invoke($this->service, $zeroCurve, 0.1);

        $this->assertSame(0.0, $output['nilai_prioritas']);
        $this->assertSame(0.0, $output['penyebut']);
    }
}
