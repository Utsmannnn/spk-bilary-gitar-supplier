<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('spk.index');
        }

        $kriterias = Kriteria::orderBy('kode')->get();
        $alternatifs = Alternatif::with('penilaians')->orderBy('kode')->get();

        return view('karyawan.index', compact('kriterias', 'alternatifs'));
    }

    public function storeSupplier(Request $request)
    {
        $request->validate([
            'kode'          => 'required|unique:alternatifs,kode',
            'nama_supplier' => 'required|string|max:255',
            'keterangan'    => 'nullable|string|max:255',
        ]);

        $alt = Alternatif::create($request->only('kode', 'nama_supplier', 'keterangan'));

        foreach ($request->nilai as $kriteriaId => $nilai) {
            Penilaian::create([
                'alternatif_id' => $alt->id,
                'kriteria_id'   => $kriteriaId,
                'nilai'         => $nilai ?? 0,
            ]);
        }

        return back()->with('success', 'Data supplier baru (' . $alt->nama_supplier . ') berhasil dikirim ke Admin!');
    }

    public function updatePenilaian(Request $request)
    {
        foreach ($request->nilai as $altId => $kriteriaData) {
            foreach ($kriteriaData as $kriteriaId => $nilai) {
                Penilaian::updateOrCreate(
                    ['alternatif_id' => $altId, 'kriteria_id' => $kriteriaId],
                    ['nilai' => $nilai]
                );
            }
        }

        return back()->with('success', 'Pembaruan data lapangan supplier berhasil disimpan & diteruskan ke Admin!');
    }
}