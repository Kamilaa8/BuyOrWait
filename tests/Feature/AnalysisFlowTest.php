<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalysisFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/analisis')->assertStatus(200);
        $this->get('/riwayat')->assertStatus(200);
    }

    public function test_store_validates_inputs_outside_0_to_100_range(): void
    {
        $this->postJson('/analisis', [
            'nama_barang' => 'Laptop',
            'kebutuhan' => -1,
            'urgensi' => 101,
            'kemampuan_keuangan' => 'abc',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'kebutuhan',
                'urgensi',
                'kemampuan_keuangan',
            ]);
    }

    public function test_store_analyzes_persists_to_database_and_appears_in_history(): void
    {
        $response = $this->postJson('/analisis', [
            'nama_barang' => 'Laptop Kerja',
            'kebutuhan' => 85,
            'urgensi' => 80,
            'kemampuan_keuangan' => 30,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'nama_barang',
                    'kebutuhan',
                    'urgensi',
                    'kemampuan_keuangan',
                    'nilai_prioritas',
                    'rekomendasi',
                    'fuzzifikasi',
                    'aturan_aktif',
                    'implikasi',
                    'agregasi',
                    'defuzzifikasi' => [
                        'metode',
                        'interval',
                        'pembilang',
                        'penyebut',
                        'nilai_prioritas',
                    ],
                    'ringkasan_rekomendasi' => [
                        'penjelasan',
                        'keuangan_rendah',
                        'peringatan_keuangan',
                    ],
                    'chart_data' => [
                        'labels',
                        'input_membership',
                        'output_membership',
                        'implication_curves',
                        'aggregation_curve',
                        'centroid',
                    ],
                ],
            ]);

        $this->assertDatabaseHas('analyses', [
            'nama_barang' => 'Laptop Kerja',
            'kebutuhan' => 85,
            'urgensi' => 80,
            'kemampuan_keuangan' => 30,
        ]);

        $this->getJson('/riwayat-analisis')
            ->assertStatus(200)
            ->assertJsonFragment([
                'nama_barang' => 'Laptop Kerja',
            ]);
    }
}
