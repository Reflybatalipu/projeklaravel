<?php

namespace App\Http\Controllers;

use App\Models\ProfilKelurahan;
use App\Models\Penduduk;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RukunWarga;

class ProfilKelurahanController extends Controller
{
    // Halaman depan, bisa dibuka siapa saja tanpa login
    public function index()
    {
        $profil = ProfilKelurahan::first();

        // Beranda: jenis kelamin dan jumlah per RW
        $pria   = Penduduk::aktif()->where('jenis_kelamin', 'like', 'L%')->count();
        $wanita = Penduduk::aktif()->where('jenis_kelamin', 'like', 'P%')->count();

        $perRw = DB::table('rukun_wargas')
            ->leftJoin('kartu_keluargas', 'kartu_keluargas.rukun_warga_id', '=', 'rukun_wargas.id')
            ->leftJoin('penduduks', function ($join) {
                $join->on('penduduks.kartu_keluarga_id', '=', 'kartu_keluargas.id')
                    ->where('penduduks.status_kependudukan', 'aktif');
            })
            ->select('rukun_wargas.nomor_rw', DB::raw('COUNT(penduduks.id) as jumlah'))
            ->groupBy('rukun_wargas.id', 'rukun_wargas.nomor_rw')
            ->orderBy('rukun_wargas.nomor_rw')
            ->get();

        return view('publik.index', compact('profil', 'pria', 'wanita', 'perRw'));
    }

    public function profil()
{
    $profil = ProfilKelurahan::first();
    $jumlahRw = RukunWarga::count(); 

    return view('publik.profil', compact('profil', 'jumlahRw'));
}

    // Edit dan simpan khusus admin
    public function edit()
    {
        //$this->hanyaAdmin();

        $profil = ProfilKelurahan::first();
        return view('admin.edit_profil_kelurahan', compact('profil'));
    }

    public function update(Request $request)
    {
        //$this->hanyaAdmin();

        $data = $request->validate([
            'nama_kelurahan' => 'required|string|max:255',
            'kecamatan'      => 'required|string|max:255',
            'kabupaten_kota' => 'required|string|max:255',
            'alamat'         => 'required|string',
            'kode_pos'       => 'nullable|string|max:10',
            'nama_lurah'     => 'required|string|max:255',
            'telepon'        => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255',
            'visi'           => 'nullable|string',
            'misi'           => 'nullable|string',
        ]);

        $profil = ProfilKelurahan::first();

        if ($profil) {
            $profil->update($data);
        } else {
            ProfilKelurahan::create($data);
        }

        return redirect()->route('publik.profil')->with('success', 'Profil kelurahan berhasil disimpan!');
    }

    private function hanyaAdmin()
    {
        abort_if(Auth::user()->peran !== 'admin', 403, 'Hanya admin yang boleh mengubah profil kelurahan.');
    }
}