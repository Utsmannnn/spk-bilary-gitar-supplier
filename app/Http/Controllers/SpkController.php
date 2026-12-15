<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\SmartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SpkController extends Controller
{
    public function index(SmartService $smartService)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('karyawan.index');
        }

        $data = $smartService->hitungSmart();
        $data['karyawans'] = User::where('role', 'karyawan')->orderBy('created_at', 'desc')->get();

        return view('spk.index', $data);
    }

    public function laporan(SmartService $smartService)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('karyawan.index');
        }

        $data = $smartService->hitungSmart();
        return view('spk.laporan', $data);
    }

    public function updateBobot(Request $request)
    {
        foreach ($request->bobot as $id => $nilaiBobot) {
            Kriteria::where('id', $id)->update(['bobot_awal' => $nilaiBobot]);
        }
        return back()->with('success', 'Bobot kriteria berhasil diperbarui!');
    }

    public function storeAlternatif(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:alternatifs,kode',
            'nama_supplier' => 'required',
        ]);

        $alt = Alternatif::create($request->only('kode', 'nama_supplier'));

        foreach ($request->nilai as $kriteriaId => $nilai) {
            Penilaian::create([
                'alternatif_id' => $alt->id,
                'kriteria_id'   => $kriteriaId,
                'nilai'         => $nilai ?? 0,
            ]);
        }

        return back()->with('success', 'Supplier baru berhasil ditambahkan!');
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
        return back()->with('success', 'Matriks penilaian berhasil disimpan!');
    }

    public function destroyAlternatif($id)
    {
        Alternatif::findOrFail($id)->delete();
        return back()->with('success', 'Data supplier berhasil dihapus!');
    }

    // FITUR MANAJEMEN AKUN KARYAWAN (KHUSUS ADMIN)
    public function storeKaryawan(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'jabatan'  => 'required|string|max:255',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'jabatan'  => $request->jabatan,
            'role'     => 'karyawan',
            'password' => Hash::make($request->password),
        ]);

        return back()->with([
            'success'    => 'Akun karyawan (' . $request->name . ') berhasil ditambahkan!',
            'active_tab' => 'akun',
        ]);
    }

    public function destroyKaryawan($id)
    {
        $user = User::where('role', 'karyawan')->findOrFail($id);
        $user->delete();

        return back()->with([
            'success'    => 'Akun karyawan berhasil dihapus!',
            'active_tab' => 'akun',
        ]);
    }
}