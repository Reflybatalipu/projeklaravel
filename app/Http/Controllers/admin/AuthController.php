<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\Pengajuan;
use App\Models\RukunWarga;

class AuthController extends Controller
{
    public function login_admin()
    {
        return view('admin.auth.login');
    }

    public function proses_login_admin(Request $data){
        $validasi = $data->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ],[
            'username.required' => 'Username harus Diisi.',
            'password.required' => 'Password harus Diisi.',
        ]);

        if (Auth::attempt($validasi)){
            $data->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if (!$user->isAdmin()){
                Auth::logout();

                return redirect()->route('login_admin')->with('error', 'Akun ini bukan akun Admin.');
            }
            return redirect()->route('dashboard_admin')->with('success', 'Selamat datang, ' . $user->nama . '!');
        }
        return back()->with('error', 'Username atau password salah.');

    }

    public function logout_admin(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login_admin')->with('success', 'Anda telah berhasil logout.');
    }

    public function dashboard_admin(Request $request)
    {
        $labelJenis = [
            'lahir'     => 'Kelahiran',
            'meninggal' => 'Kematian',
            'masuk'     => 'Pindah Masuk',
            'keluar'    => 'Pindah Keluar',
        ];

        $warnaJenis = [
            'lahir'     => 'bg-success',
            'meninggal' => 'bg-secondary',
            'masuk'     => 'bg-primary',
            'keluar'    => 'bg-warning text-dark',
        ];

        $riwayat = Pengajuan::with(['penduduk', 'kartuKeluarga'])
            ->whereNotNull('diproses_at')
            ->latest('diproses_at')
            ->take(20)
            ->get()
            ->map(function ($p) use ($labelJenis, $warnaJenis) {
                $nama = in_array($p->jenis, ['tambah_anggota', 'masuk'])
                    ? ($p->data['nama_lengkap'] ?? '-')
                    : ($p->penduduk->nama_lengkap ?? '-');

                return [
                    'diproses'  => $p->diproses_at?->format('d-m-Y H:i') ?? '-',
                    'jenis'     => $labelJenis[$p->jenis] ?? ucfirst($p->jenis),
                    'warna'     => $warnaJenis[$p->jenis] ?? 'bg-dark',
                    'nama'      => $nama,
                    'no_kk'     => $p->kartuKeluarga->no_kk ?? '-',
                    'disetujui' => $p->status === Pengajuan::STATUS_SELESAI,
                    'catatan'   => $p->catatan_rw ?? '-',
                ];
            });

        //kartu statistik
        $statistik = [
            'Total Penduduk'       => Penduduk::count(),
            'Jumlah KK'            => KartuKeluarga::count(),
            'Peristiwa Bulan Ini'  => Pengajuan::whereYear('created_at', now()->year)
                                        ->whereMonth('created_at', now()->month)->count(),
            'Menunggu Validasi RW' => Pengajuan::whereNull('diproses_at')->count(),
        ];

        //pantau peristiwa
        $peristiwa = Pengajuan::with(['penduduk', 'kartuKeluarga'])
            ->when($request->rw, fn ($q, $rw) => $q->whereHas('kartuKeluarga', fn ($k) => $k->where('rukun_warga_id', $rw)))
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->when($request->status === 'menunggu', fn ($q) => $q->whereNull('diproses_at'))
            ->when($request->status === 'disetujui', fn ($q) => $q->whereNotNull('diproses_at')->where('status', Pengajuan::STATUS_SELESAI))
            ->when($request->status === 'ditolak', fn ($q) => $q->whereNotNull('diproses_at')->where('status', '!=', Pengajuan::STATUS_SELESAI))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->sampai, fn ($q, $s) => $q->whereDate('created_at', '<=', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        //rekap per rw
        $rekap = AdminController::rekapPerRw();
        $rw = RukunWarga::orderBy('nomor_rw')->get();
        $mapRw = $rw->keyBy('id');

        return view('admin.dashboard', compact('riwayat', 'statistik', 'peristiwa', 'rekap', 'rw', 'mapRw', 'labelJenis'));
    }
}