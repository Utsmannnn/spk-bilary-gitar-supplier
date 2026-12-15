<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;

class SmartService
{
    public function hitungSmart(): array
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $alternatifs = Alternatif::orderBy('kode')->get();
        $penilaians = Penilaian::all();

        $totalBobot = $kriterias->sum('bobot_awal');
        $bobotNormal = [];
        foreach ($kriterias as $k) {
            $bobotNormal[$k->id] = $totalBobot > 0 ? ($k->bobot_awal / $totalBobot) : 0;
        }

        $ekstrem = [];
        foreach ($kriterias as $k) {
            $nilaiKriteria = $penilaians->where('kriteria_id', $k->id)->pluck('nilai');
            $ekstrem[$k->id] = [
                'max' => $nilaiKriteria->max() ?? 0,
                'min' => $nilaiKriteria->min() ?? 0,
            ];
        }

        $hasil = [];
        foreach ($alternatifs as $alt) {
            $totalSkor = 0;
            $nilaiMentah = [];
            $detailUtility = [];
            $detailTerbobot = [];

            foreach ($kriterias as $k) {
                $record = $penilaians->where('alternatif_id', $alt->id)
                                     ->where('kriteria_id', $k->id)
                                     ->first();
                $cout = $record ? $record->nilai : 0;
                $cmax = $ekstrem[$k->id]['max'];
                $cmin = $ekstrem[$k->id]['min'];
                $selisih = $cmax - $cmin;

                if ($selisih == 0) {
                    $utility = 0;
                } elseif ($k->tipe === 'Cost') {
                    $utility = ($cmax - $cout) / $selisih;
                } else {
                    $utility = ($cout - $cmin) / $selisih;
                }

                $terbobot = $utility * $bobotNormal[$k->id];
                $totalSkor += $terbobot;

                $nilaiMentah[$k->kode] = $cout;
                $detailUtility[$k->kode] = round($utility, 4);
                $detailTerbobot[$k->kode] = round($terbobot, 4);
            }

            $hasil[] = [
                'id'            => $alt->id,
                'kode'          => $alt->kode,
                'nama_supplier' => $alt->nama_supplier,
                'mentah'        => $nilaiMentah,
                'utility'       => $detailUtility,
                'terbobot'      => $detailTerbobot,
                'nilai_akhir'   => round($totalSkor, 4),
            ];
        }

        $ranking = $hasil;
        usort($ranking, fn($a, $b) => $b['nilai_akhir'] <=> $a['nilai_akhir']);
        foreach ($ranking as $index => &$row) {
            $row['peringkat'] = $index + 1;
        }

        return [
            'kriterias'   => $kriterias,
            'alternatifs' => $alternatifs,
            'totalBobot'  => $totalBobot,
            'bobotNormal' => $bobotNormal,
            'ekstrem'     => $ekstrem,
            'matriks'     => $hasil,
            'ranking'     => $ranking,
        ];
    }
}