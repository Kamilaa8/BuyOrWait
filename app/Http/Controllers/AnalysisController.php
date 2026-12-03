<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use App\Services\FuzzyMamdaniService;
use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function store(
        Request $request,
        FuzzyMamdaniService $fuzzyService
    ) {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kebutuhan' => 'required|numeric|min:0|max:100',
            'urgensi' => 'required|numeric|min:0|max:100',
            'kemampuan_keuangan' => 'required|numeric|min:0|max:100',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.string' => 'Nama barang harus berupa teks.',
            'nama_barang.max' => 'Nama barang maksimal 255 karakter.',
            'kebutuhan.required' => 'Nilai kebutuhan wajib diisi.',
            'urgensi.required' => 'Nilai urgensi wajib diisi.',
            'kemampuan_keuangan.required' => 'Nilai kemampuan keuangan wajib diisi.',
            '*.numeric' => 'Input harus berupa angka.',
            '*.min' => 'Nilai tidak boleh kurang dari 0.',
            '*.max' => 'Nilai tidak boleh lebih dari 100.',
        ]);

        $result = $fuzzyService->analyze(
            (float) $validated['kebutuhan'],
            (float) $validated['urgensi'],
            (float) $validated['kemampuan_keuangan']
        );

        $analysis = Analysis::create([
            'nama_barang' => $validated['nama_barang'],
            'kebutuhan' => $validated['kebutuhan'],
            'urgensi' => $validated['urgensi'],
            'kemampuan_keuangan' => $validated['kemampuan_keuangan'],
            'nilai_prioritas' => $result['nilai_prioritas'],
            'rekomendasi' => $result['rekomendasi'],
        ]);

        return response()->json([
            'message' => 'Analisis berhasil dilakukan.',
            'data' => [
                'id' => $analysis->id,
                'nama_barang' => $analysis->nama_barang,
                'kebutuhan' => $analysis->kebutuhan,
                'urgensi' => $analysis->urgensi,
                'kemampuan_keuangan' => $analysis->kemampuan_keuangan,
                'nilai_prioritas' => $result['nilai_prioritas'],
                'rekomendasi' => $result['rekomendasi'],
                'fuzzifikasi' => $result['fuzzifikasi'],
                'aturan_aktif' => $result['aturan_aktif'],
                'implikasi' => $result['implikasi'],
                'agregasi' => $result['agregasi'],
                'defuzzifikasi' => $result['defuzzifikasi'],
                'ringkasan_rekomendasi' => $result['ringkasan_rekomendasi'],
                'chart_data' => $result['chart_data'],
            ],
        ], 201);
    }

    public function index()
    {
        $analyses = Analysis::latest()->get();

        return response()->json([
            'message' => 'Riwayat analisis berhasil diambil.',
            'data' => $analyses,
        ]);
    }
}
