<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\RukunWarga;


use Illuminate\Http\Request;

class RegistrasiController extends Controller
{

    //Regis Penduduk
    public function regis(){
        $daftarRw = RukunWarga::orderBy('nomor_rw')->get();
        return view('autentikasi.registrasi', compact('daftarRw'));
    }

    //Regis Penduduk
    public function prosesRegis(Request $data){
        $validasi = $data->validate([
            'no_kk' => 'required|string|max:255|unique:kartu_keluargas,no_kk',
            'nik' => 'required|string|max:255|unique:penduduks,nik',
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|unique:users,username|string|max:255',
            'password' => 'required|string|min:8',
            'rukun_warga_id' => 'required|exists:rukun_wargas,id',  

        ],[
            'no_kk.required' => 'Nomor Kartu Keluarga Harus Diisi.',
            'no_kk.unique' => 'Nomor Kartu Keluarga Sudah Terdaftar.',
            'nik.required' => 'NIK harus Diisi.',
            'nik.unique' => 'NIK Sudah Terdaftar.',
            'nama_lengkap.required' => 'Nama harus Diisi.',
            'username.required' => 'Username harus Diisi.',
            'username.unique' => 'Username sudah terdaftar, gunakan Username lain.',
            'password.required' => 'Password harus Diisi.',
            'password.min' => 'Password Minimal 8 Karakter.',
            'rukun_warga_id.required' => 'RW harus dipilih.',       
            'rukun_warga_id.exists'   => 'RW yang dipilih tidak valid.',
        ]);

        DB::transaction(function () use ($validasi) {

        $user = User::create([
            'nama' => $validasi['nama_lengkap'],
            'username' => $validasi['username'],
            'password' => Hash::make($validasi['password']),
            'peran' => 'warga',
            'status_verifikasi' => 'pending', 
        ]);

        $kk = KartuKeluarga::create([
            'user_id' => $user->id,
            'no_kk' => $validasi['no_kk'],
            'rukun_warga_id' => $validasi['rukun_warga_id']
        ]);

        $penduduk = Penduduk::create([
            'kartu_keluarga_id' => $kk->id,
            'nik' => $validasi['nik'],
            'nama_lengkap' => $validasi['nama_lengkap'],
            'hubungan_keluarga' => 'Kepala Keluarga'
        ]);

        return compact('user', 'kk', 'penduduk');

        });

        return redirect()->route('login')->with('success', 'Registrasi Berhasil! Menunggu Verifikasi.');
    }

    //Login Penduduk
    public function login(){
        return view('autentikasi.login');
    }

    //Login Penduduk
    public function cekLogin(Request $data){
        $validasi = $data->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ],[
            'username.required' => 'Username harus Diisi.',
            'password.required' => 'Password harus Diisi.',
        ]);

        $input = $validasi['username'];
        
        $user = User::where('username', $validasi['username'])->first();

        if (!$user){
            $user = User::whereHas('kartuKeluarga.kepala', function ($q) use ($input){
                $q->where('nik', $input);
            })->first();
        }

        if (!$user) {
            return back()->with('error', 'Username atau NIK belum terdaftar. Silakan daftar terlebih dahulu.');
        }

        if (Auth::attempt(['username' => $user->username, 'password' => $validasi['password']])){
            $data->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if ($user->isPending()){
                Auth::logout();
                return redirect()->route('login')->with('error', 'Akun ini belum diverifikasi RW.');
            }

            if ($user->isDitolak()){
                Auth::logout();
                return redirect()->route('login')->with('error', 'Akun ini ditolak RW.');
            }

            if (!$user->isWarga()){
                Auth::logout();
                return redirect()->route('login')->with('error', 'Akun ini bukan akun Kepala Keluarga atau belum terdaftar.');
            }
            
            return redirect()->route('beranda.penduduk');
        }

        
        return back()->with('error', 'Username atau password salah.');

    }

    //Logout Penduduk
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

       return redirect()->route('publik.index')->with('success', 'Anda berhasil logout.');

    }
}