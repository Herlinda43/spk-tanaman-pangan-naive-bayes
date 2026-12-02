<?php

namespace App\Http\Controllers;

use App\Services\NaiveBayesService;
use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    public function index(Request $request)
    {
        $riwayat = $request->session()->get('riwayat_rekomendasi', []);

        return view('rekomendasi.index', [
            'hasil' => null,
            'input' => [],
            'riwayat' => $riwayat,
        ]);
    }

    public function proses(Request $request, NaiveBayesService $naiveBayes)
    {
        $validated = $request->validate([
            'n' => ['required', 'numeric'],
            'p' => ['required', 'numeric'],
            'k' => ['required', 'numeric'],
            'ph' => ['required', 'numeric', 'min:0', 'max:14'],
            'lembap' => ['required', 'numeric', 'min:0', 'max:100'],
            'suhu' => ['required', 'numeric'],
            'hujan' => ['required', 'numeric', 'min:0'],
        ]);

        $peringkat = $naiveBayes->rekomendasikan($validated);
        $terbaik = $peringkat[0] ?? null;

        $itemRiwayat = [
            'waktu' => now()->format('d-m-Y H:i'),
            'input' => $validated,
            'terbaik' => $terbaik,
        ];

        $riwayat = $request->session()->get('riwayat_rekomendasi', []);
        array_unshift($riwayat, $itemRiwayat);
        $request->session()->put('riwayat_rekomendasi', $riwayat);

        return view('rekomendasi.index', [
            'hasil' => $peringkat,
            'input' => $validated,
            'riwayat' => $riwayat,
        ]);
    }
}
