<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Pengiriman;
use App\Services\SmartService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SpkController extends Controller
{
    public function __construct(private readonly SmartService $smart)
    {
    }

    public function index(Request $request): View
    {
        $nameCol = SmartService::getSupplierNameColumn();
        $hasKeterangan = Schema::hasColumn('alternatifs', 'keterangan');

        $alternatifs = Alternatif::orderBy('kode')->get()->map(function ($alt) use ($nameCol) {
            $alt->display_name = $alt->{$nameCol} ?? $alt->nama ?? $alt->kode;
            $alt->jumlah_transaksi = Pengiriman::where('alternatif_id', $alt->id)->count();
            return $alt;
        });

        $maxNum = 0;
        foreach ($alternatifs as $alt) {
            if (preg_match('/(\d+)/', $alt->kode, $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }
        $nextKode = 'A' . ($maxNum + 1);

        $defaultStep = $alternatifs->isEmpty() ? 1 : 2;
        $step = (int) $request->query('step', session('active_step', $defaultStep));
        $step = max(1, min(4, $step));

        // Data riwayat untuk Langkah 2
        $now = Carbon::now('Asia/Jakarta');
        $weekStart = $now->copy()->startOfWeek(Carbon::MONDAY)->toDateString();
        $weekEnd = $now->copy()->endOfWeek(Carbon::SUNDAY)->toDateString();
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();

        $countMinggu = Pengiriman::whereBetween('tanggal_kirim', [$weekStart, $weekEnd])->count();
        $countBulan = Pengiriman::whereBetween('tanggal_kirim', [$monthStart, $monthEnd])->count();
        $countSemua = Pengiriman::count();
        $countMenunggu = Pengiriman::where('status_rekap', 'menunggu')->count();

        $defaultFilter = ($countMinggu > 0) ? 'minggu' : 'semua';
        $filter = $request->query('filter', $defaultFilter);
        if (!in_array($filter, ['minggu', 'bulan', 'semua'], true)) {
            $filter = 'semua';
        }

        $riwayatQuery = Pengiriman::with('alternatif')
            ->orderByDesc('tanggal_kirim')
            ->orderByDesc('id');

        if ($filter === 'minggu') {
            $riwayatQuery->whereBetween('tanggal_kirim', [$weekStart, $weekEnd]);
            $filterLabel = SmartService::formatTanggalIndo($weekStart) . ' – ' . SmartService::formatTanggalIndo($weekEnd);
        } elseif ($filter === 'bulan') {
            $riwayatQuery->whereBetween('tanggal_kirim', [$monthStart, $monthEnd]);
            $filterLabel = SmartService::daftarBulan()[(int) $now->month] . ' ' . $now->year;
        } else {
            $filterLabel = 'Seluruh Riwayat';
        }

        $riwayats = $riwayatQuery->get();

        // Periode evaluasi untuk Langkah 3
        $evaluatedPeriod = session('evaluated_period');
        if ($request->filled('periode_tipe')) {
            $periode = SmartService::resolvePeriod(
                (string) $request->query('periode_tipe'),
                $request->query('anchor_date'),
                $request->query('bulan') ? (int) $request->query('bulan') : null,
                $request->query('tahun') ? (int) $request->query('tahun') : null,
                $request->query('start_date'),
                $request->query('end_date')
            );
        } elseif (is_array($evaluatedPeriod)) {
            $periode = $evaluatedPeriod;
        } else {
            $periode = SmartService::resolvePeriod('minggu', $now->toDateString());
        }

        $hasilRekap = $this->smart->hitungPeriodik($periode['start'], $periode['end']);

        // Hasil Langkah 4 hanya muncul setelah user menekan "Proses & Lihat Peringkat"
        $hasilEvaluated = null;
        if (is_array($evaluatedPeriod)) {
            $hasilEvaluated = $this->smart->hitungPeriodik($evaluatedPeriod['start'], $evaluatedPeriod['end']);
            if (empty($hasilEvaluated['rekap'])) {
                $hasilEvaluated = null;
                $evaluatedPeriod = null;
            }
        }

        return view('spk.index', [
            'step' => $step,
            'alternatifs' => $alternatifs,
            'hasKeterangan' => $hasKeterangan,
            'nextKode' => $nextKode,
            'nameCol' => $nameCol,
            'riwayats' => $riwayats,
            'filter' => $filter,
            'filterLabel' => $filterLabel,
            'countMinggu' => $countMinggu,
            'countBulan' => $countBulan,
            'countSemua' => $countSemua,
            'countMenunggu' => $countMenunggu,
            'periode' => $periode,
            'hasilRekap' => $hasilRekap,
            'evaluatedPeriod' => $evaluatedPeriod,
            'hasilEvaluated' => $hasilEvaluated,
            'daftarBulan' => SmartService::daftarBulan(),
            'today' => $now->toDateString(),
            'lastWeekAnchor' => $now->copy()->subWeek()->toDateString(),
        ]);
    }

    public function storeAlternatif(Request $request): RedirectResponse
    {
        $nameCol = SmartService::getSupplierNameColumn();
        $hasKeterangan = Schema::hasColumn('alternatifs', 'keterangan');

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('alternatifs', 'kode')],
            'nama_supplier' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'kode.required' => 'Kode supplier wajib diisi.',
            'kode.unique' => 'Kode supplier tersebut sudah terdaftar.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
        ]);

        $data = [
            'kode' => strtoupper(trim($validated['kode'])),
            $nameCol => trim($validated['nama_supplier']),
        ];
        if ($hasKeterangan) {
            $data['keterangan'] = $validated['keterangan'] ?? null;
        }

        DB::table('alternatifs')->insert(array_merge($data, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return redirect()
            ->route('spk.index', ['step' => 1])
            ->with('success', 'Supplier ' . $data['kode'] . ' — ' . $data[$nameCol] . ' berhasil ditambahkan.');
    }

    public function updateAlternatif(Request $request, int $id): RedirectResponse
    {
        $nameCol = SmartService::getSupplierNameColumn();
        $hasKeterangan = Schema::hasColumn('alternatifs', 'keterangan');

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('alternatifs', 'kode')->ignore($id)],
            'nama_supplier' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'kode.required' => 'Kode supplier wajib diisi.',
            'kode.unique' => 'Kode supplier sudah digunakan supplier lain.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
        ]);

        $data = [
            'kode' => strtoupper(trim($validated['kode'])),
            $nameCol => trim($validated['nama_supplier']),
            'updated_at' => now(),
        ];
        if ($hasKeterangan) {
            $data['keterangan'] = $validated['keterangan'] ?? null;
        }

        DB::table('alternatifs')->where('id', $id)->update($data);

        return redirect()
            ->route('spk.index', ['step' => 1])
            ->with('success', 'Data supplier ' . $data['kode'] . ' berhasil diperbarui.');
    }

    public function destroyAlternatif(int $id): RedirectResponse
    {
        $alt = Alternatif::findOrFail($id);
        $kode = $alt->kode;
        $alt->delete();

        return redirect()
            ->route('spk.index', ['step' => 1])
            ->with('success', 'Supplier ' . $kode . ' beserta riwayat pengirimannya berhasil dihapus.');
    }

    public function storePengiriman(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alternatif_id' => ['required', 'exists:alternatifs,id'],
            'tanggal_kirim' => ['required', 'date'],
            'lama_kirim' => ['required', 'numeric', 'min:0.5', 'max:365'],
            'kualitas' => ['required', 'integer', 'min:1', 'max:5'],
            'harga' => ['required', 'integer', 'min:1'],
            'garansi' => ['required', 'integer', 'min:1', 'max:5'],
            'kapasitas_pcs' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'alternatif_id.required' => 'Pilih supplier terlebih dahulu.',
            'tanggal_kirim.required' => 'Tanggal kedatangan wajib diisi.',
            'lama_kirim.required' => 'Lama pengiriman wajib diisi.',
            'harga.required' => 'Harga komponen wajib diisi.',
            'kapasitas_pcs.required' => 'Jumlah pasokan (pcs) wajib diisi.',
            'kapasitas_pcs.min' => 'Jumlah pasokan minimal 1 pcs.',
        ]);

        Pengiriman::create(array_merge($validated, [
            'status_rekap' => 'menunggu',
        ]));

        return redirect()
            ->route('spk.index', ['step' => 2, 'filter' => $request->input('current_filter', 'semua')])
            ->with('success', 'Pengiriman berhasil dicatat (status: Menunggu Rekap). Peringkat akan dihitung pada Langkah 3.');
    }

    public function destroyPengiriman(Request $request, int $id): RedirectResponse
    {
        $row = Pengiriman::findOrFail($id);
        $row->delete();

        return redirect()
            ->route('spk.index', ['step' => 2, 'filter' => $request->input('current_filter', 'semua')])
            ->with('success', 'Transaksi pengiriman berhasil dihapus.');
    }

    public function updateBobot(Request $request): RedirectResponse
    {
        $this->simpanBobotDariRequest($request);

        return redirect()
            ->route('spk.index', array_merge(['step' => 3], $this->extractPeriodQuery($request)))
            ->with('success', 'Bobot prioritas kriteria berhasil disimpan.');
    }

    public function prosesEvaluasi(Request $request): RedirectResponse
    {
        if ($request->has('bobot')) {
            $this->simpanBobotDariRequest($request);
        }

        $weightCol = SmartService::getWeightColumn();
        $totalBobot = (float) Kriteria::all()->sum(fn ($k) => (float) ($k->{$weightCol} ?? 0));

        if ($totalBobot <= 0) {
            return redirect()
                ->route('spk.index', array_merge(['step' => 3], $this->extractPeriodQuery($request)))
                ->withErrors(['bobot' => 'Total bobot kriteria harus lebih dari 0 sebelum menghitung peringkat.']);
        }

        $periode = SmartService::resolvePeriod(
            (string) $request->input('periode_tipe', 'minggu'),
            $request->input('anchor_date'),
            $request->input('bulan') ? (int) $request->input('bulan') : null,
            $request->input('tahun') ? (int) $request->input('tahun') : null,
            $request->input('start_date'),
            $request->input('end_date')
        );

        $adaData = Pengiriman::whereBetween('tanggal_kirim', [$periode['start'], $periode['end']])->exists();
        if (!$adaData) {
            return redirect()
                ->route('spk.index', array_merge(['step' => 3], $this->extractPeriodQuery($request)))
                ->withErrors(['periode' => 'Belum ada transaksi pengiriman pada periode ' . $periode['label'] . '. Catat barang masuk di Langkah 2 terlebih dahulu.']);
        }

        Pengiriman::whereBetween('tanggal_kirim', [$periode['start'], $periode['end']])
            ->update(['status_rekap' => 'direkap']);

        $request->session()->put('evaluated_period', $periode);

        return redirect()
            ->route('spk.index', [
                'step' => 4,
                'periode_tipe' => $periode['tipe'],
                'anchor_date' => $periode['anchor_date'],
                'bulan' => $periode['bulan'],
                'tahun' => $periode['tahun'],
                'start_date' => $periode['start'],
                'end_date' => $periode['end'],
            ])
            ->with('success', 'Evaluasi periode ' . $periode['label'] . ' berhasil diproses.');
    }

    public function laporan(Request $request): View
    {
        $evaluatedPeriod = session('evaluated_period');
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $periode = SmartService::resolvePeriod(
                (string) $request->query('periode_tipe', 'rentang'),
                $request->query('anchor_date'),
                $request->query('bulan') ? (int) $request->query('bulan') : null,
                $request->query('tahun') ? (int) $request->query('tahun') : null,
                $request->query('start_date'),
                $request->query('end_date')
            );
        } elseif (is_array($evaluatedPeriod)) {
            $periode = $evaluatedPeriod;
        } else {
            $periode = null;
        }

        $hasil = $periode ? $this->smart->hitungPeriodik($periode['start'], $periode['end']) : null;

        return view('spk.laporan', [
            'periode' => $periode,
            'hasil' => $hasil,
            'tanggalCetak' => SmartService::formatTanggalIndo(Carbon::now('Asia/Jakarta'), true),
        ]);
    }

    private function simpanBobotDariRequest(Request $request): void
    {
        $validated = $request->validate([
            'bobot' => ['required', 'array'],
            'bobot.*' => ['required', 'numeric', 'min:0'],
        ], [
            'bobot.*.numeric' => 'Nilai bobot harus berupa angka.',
            'bobot.*.min' => 'Nilai bobot tidak boleh negatif.',
        ]);

        $weightCol = SmartService::getWeightColumn();
        $hasNormCol = Schema::hasColumn('kriterias', 'bobot_normalisasi');
        $total = array_sum(array_map('floatval', $validated['bobot']));

        foreach ($validated['bobot'] as $kriteriaId => $nilai) {
            $val = (float) $nilai;
            $update = [$weightCol => $val, 'updated_at' => now()];
            if ($hasNormCol) {
                $update['bobot_normalisasi'] = $total > 0 ? round($val / $total, 6) : 0;
            }
            DB::table('kriterias')->where('id', (int) $kriteriaId)->update($update);
        }
    }

    private function extractPeriodQuery(Request $request): array
    {
        return array_filter([
            'periode_tipe' => $request->input('periode_tipe'),
            'anchor_date' => $request->input('anchor_date'),
            'bulan' => $request->input('bulan'),
            'tahun' => $request->input('tahun'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
        ], fn ($v) => $v !== null && $v !== '');
    }
}
