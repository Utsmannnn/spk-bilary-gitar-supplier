<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Pengiriman;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class SmartService
{
    private const BULAN_PENDEK = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    private const BULAN_PANJANG = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public static function daftarBulan(): array
    {
        return self::BULAN_PANJANG;
    }

    public static function formatTanggalIndo($date, bool $panjang = false): string
    {
        if (!$date) {
            return '-';
        }
        $c = $date instanceof Carbon ? $date : Carbon::parse($date);
        $bulan = $panjang ? self::BULAN_PANJANG[$c->month] : self::BULAN_PENDEK[$c->month];
        return $c->day . ' ' . $bulan . ' ' . $c->year;
    }

    public static function formatAngka(float $val, int $decimals = 2): string
    {
        $formatted = number_format($val, $decimals, '.', '');
        if ($decimals > 0) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }
        return $formatted === '' ? '0' : $formatted;
    }

    public static function getWeightColumn(): string
    {
        return Schema::hasColumn('kriterias', 'bobot_awal') ? 'bobot_awal' : 'bobot';
    }

    public static function getSupplierNameColumn(): string
    {
        return Schema::hasColumn('alternatifs', 'nama_supplier') ? 'nama_supplier' : 'nama';
    }

    public static function metaKriteria(): array
    {
        return [
            'C1' => ['field' => 'lama_kirim', 'agg' => 'AVG', 'agg_label' => 'Rata-rata', 'satuan' => 'Hari', 'label' => 'Lama Pengiriman'],
            'C2' => ['field' => 'kualitas', 'agg' => 'AVG', 'agg_label' => 'Rata-rata', 'satuan' => 'Skala 1–5', 'label' => 'Kualitas Material'],
            'C3' => ['field' => 'harga', 'agg' => 'AVG', 'agg_label' => 'Rata-rata', 'satuan' => 'Rp', 'label' => 'Harga Komponen'],
            'C4' => ['field' => 'garansi', 'agg' => 'AVG', 'agg_label' => 'Rata-rata', 'satuan' => 'Skala 1–5', 'label' => 'Garansi & Retur'],
            'C5' => ['field' => 'kapasitas_pcs', 'agg' => 'SUM', 'agg_label' => 'Total', 'satuan' => 'pcs', 'label' => 'Kapasitas Pasokan'],
        ];
    }

    public static function resolvePeriod(
        string $tipe = 'minggu',
        ?string $anchorDate = null,
        ?int $bulan = null,
        ?int $tahun = null,
        ?string $startInput = null,
        ?string $endInput = null
    ): array {
        $now = Carbon::now('Asia/Jakarta');
        $tipe = in_array($tipe, ['minggu', 'bulan', 'rentang'], true) ? $tipe : 'minggu';

        try {
            $anchor = $anchorDate ? Carbon::parse($anchorDate) : $now->copy();
        } catch (\Throwable) {
            $anchor = $now->copy();
        }

        $bulan = ($bulan && $bulan >= 1 && $bulan <= 12) ? $bulan : (int) $now->month;
        $tahun = ($tahun && $tahun >= 2020 && $tahun <= 2100) ? $tahun : (int) $now->year;

        if ($tipe === 'bulan') {
            $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $label = self::BULAN_PANJANG[$bulan] . ' ' . $tahun;
        } elseif ($tipe === 'rentang') {
            try {
                $start = $startInput ? Carbon::parse($startInput) : $now->copy()->startOfMonth();
            } catch (\Throwable) {
                $start = $now->copy()->startOfMonth();
            }
            try {
                $end = $endInput ? Carbon::parse($endInput) : $now->copy();
            } catch (\Throwable) {
                $end = $now->copy();
            }
            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }
            $label = self::formatTanggalIndo($start) . ' – ' . self::formatTanggalIndo($end);
        } else {
            $start = $anchor->copy()->startOfWeek(Carbon::MONDAY);
            $end = $anchor->copy()->endOfWeek(Carbon::SUNDAY);
            $label = self::formatTanggalIndo($start) . ' – ' . self::formatTanggalIndo($end);
        }

        return [
            'tipe' => $tipe,
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'label' => $label,
            'anchor_date' => $anchor->toDateString(),
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];
    }

    public function hitungPeriodik(string $startDate, string $endDate): array
    {
        $weightCol = self::getWeightColumn();
        $nameCol = self::getSupplierNameColumn();
        $meta = self::metaKriteria();

        $kriterias = Kriteria::orderBy('kode')->get();
        $totalBobot = (float) $kriterias->sum(fn ($k) => (float) ($k->{$weightCol} ?? 0));

        $normBobot = [];
        foreach ($kriterias as $k) {
            $b = (float) ($k->{$weightCol} ?? 0);
            $normBobot[$k->id] = $totalBobot > 0 ? $b / $totalBobot : 0.0;
        }

        $pengirimans = Pengiriman::with('alternatif')
            ->whereBetween('tanggal_kirim', [$startDate, $endDate])
            ->get();

        $grouped = $pengirimans->groupBy('alternatif_id');
        $rekap = [];

        foreach ($grouped as $altId => $items) {
            $alt = $items->first()?->alternatif;
            if (!$alt) {
                continue;
            }

            $nilai = [];
            foreach ($kriterias as $k) {
                $cfg = $meta[$k->kode] ?? null;
                if (!$cfg) {
                    $nilai[$k->id] = 0.0;
                    continue;
                }
                if ($cfg['agg'] === 'SUM') {
                    $nilai[$k->id] = (float) $items->sum($cfg['field']);
                } else {
                    $nilai[$k->id] = round((float) $items->avg($cfg['field']), 4);
                }
            }

            $rekap[$altId] = [
                'id' => (int) $altId,
                'kode' => $alt->kode,
                'nama' => $alt->{$nameCol} ?? $alt->nama ?? $alt->kode,
                'jumlah_kirim' => $items->count(),
                'total_pcs' => (int) $items->sum('kapasitas_pcs'),
                'nilai' => $nilai,
            ];
        }

        uasort($rekap, fn ($a, $b) => strnatcasecmp($a['kode'], $b['kode']));

        $cmax = [];
        $cmin = [];
        foreach ($kriterias as $k) {
            if (empty($rekap)) {
                $cmax[$k->id] = 0.0;
                $cmin[$k->id] = 0.0;
                continue;
            }
            $vals = array_map(fn ($row) => $row['nilai'][$k->id] ?? 0.0, $rekap);
            $cmax[$k->id] = (float) max($vals);
            $cmin[$k->id] = (float) min($vals);
        }

        $utility = [];
        $peringkat = [];
        foreach ($rekap as $altId => $row) {
            $skor = 0.0;
            foreach ($kriterias as $k) {
                $val = $row['nilai'][$k->id] ?? 0.0;
                $max = $cmax[$k->id] ?? 0.0;
                $min = $cmin[$k->id] ?? 0.0;
                $range = $max - $min;

                if ($range <= 0) {
                    $u = 1.0;
                } elseif (strtolower($k->tipe) === 'cost') {
                    $u = ($max - $val) / $range;
                } else {
                    $u = ($val - $min) / $range;
                }

                $utility[$altId][$k->id] = $u;
                $skor += ($normBobot[$k->id] ?? 0.0) * $u;
            }

            $peringkat[] = [
                'id' => $row['id'],
                'kode' => $row['kode'],
                'nama' => $row['nama'],
                'jumlah_kirim' => $row['jumlah_kirim'],
                'total_pcs' => $row['total_pcs'],
                'skor' => $skor,
            ];
        }

        usort($peringkat, function ($a, $b) {
            if (abs($b['skor'] - $a['skor']) > 1e-9) {
                return $b['skor'] <=> $a['skor'];
            }
            if ($b['jumlah_kirim'] !== $a['jumlah_kirim']) {
                return $b['jumlah_kirim'] <=> $a['jumlah_kirim'];
            }
            return strnatcasecmp($a['kode'], $b['kode']);
        });

        return [
            'kriterias' => $kriterias,
            'meta' => $meta,
            'weightCol' => $weightCol,
            'nameCol' => $nameCol,
            'totalBobot' => $totalBobot,
            'normBobot' => $normBobot,
            'totalTransaksi' => $pengirimans->count(),
            'rekap' => $rekap,
            'cmax' => $cmax,
            'cmin' => $cmin,
            'utility' => $utility,
            'peringkat' => $peringkat,
            'topSupplier' => $peringkat[0] ?? null,
        ];
    }
}
