<?php

namespace App\Services;

class NaiveBayesService
{
    public function rekomendasikan(array $input): array
    {
        $profilTanaman = [
            [
                'id' => 1,
                'nama' => 'Jagung Manis',
                'prior' => 0.35,
                'target' => [
                    'n' => 80,
                    'p' => 45,
                    'k' => 50,
                    'ph' => 6.5,
                    'lembap' => 75,
                    'suhu' => 28,
                    'hujan' => 150,
                ],
                'catatan' => 'Cocok untuk pH mendekati netral dan kelembapan sedang.',
            ],
            [
                'id' => 2,
                'nama' => 'Padi',
                'prior' => 0.35,
                'target' => [
                    'n' => 100,
                    'p' => 50,
                    'k' => 60,
                    'ph' => 6.0,
                    'lembap' => 85,
                    'suhu' => 27,
                    'hujan' => 200,
                ],
                'catatan' => 'Membutuhkan kelembapan dan ketersediaan air yang lebih tinggi.',
            ],
            [
                'id' => 3,
                'nama' => 'Kedelai',
                'prior' => 0.30,
                'target' => [
                    'n' => 50,
                    'p' => 60,
                    'k' => 55,
                    'ph' => 6.3,
                    'lembap' => 70,
                    'suhu' => 29,
                    'hujan' => 120,
                ],
                'catatan' => 'Toleran pada kondisi kering-sedang dengan drainase baik.',
            ],
        ];

        $skorMentah = [];
        $totalSkor = 0;

        foreach ($profilTanaman as $tanaman) {
            $likelihood = 1.0;

            foreach ($tanaman['target'] as $kunci => $nilaiIdeal) {
                $nilaiInput = (float) ($input[$kunci] ?? $nilaiIdeal);
                $selisih = abs($nilaiInput - $nilaiIdeal);
                $skala = max((float) $nilaiIdeal, 1.0);
                $probFitur = max(0.05, 1.0 - min(0.90, $selisih / ($skala * 1.5)));
                $likelihood *= $probFitur;
            }

            $posterior = $tanaman['prior'] * $likelihood;
            $skorMentah[] = [
                'id' => $tanaman['id'],
                'nama' => $tanaman['nama'],
                'catatan' => $tanaman['catatan'],
                'posterior' => $posterior,
            ];
            $totalSkor += $posterior;
        }

        $hasil = [];
        foreach ($skorMentah as $item) {
            $persen = $totalSkor > 0 ? round(($item['posterior'] / $totalSkor) * 100, 2) : 0;
            $hasil[] = [
                'id' => $item['id'],
                'nama' => $item['nama'],
                'catatan' => $item['catatan'],
                'probabilitas' => $persen,
            ];
        }

        usort($hasil, fn($a, $b) => $b['probabilitas'] <=> $a['probabilitas']);

        return $hasil;
    }
}
