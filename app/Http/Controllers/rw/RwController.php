<?php

namespace App\Http\Controllers\rw;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Penduduk;
use App\Models\RukunWarga;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RwController extends Controller
{
    // Jenis pengajuan yang divalidasi RW
    private const JENIS_RW = ['tambah_anggota', 'meninggal', 'masuk', 'keluar'];

    /* ---------- Login & logout ---------- */

    public function login()
    {
        return view('rw.login');
    }

    public function cekLogin(Request $request)
    {
        $kredensial = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username harus diisi.',
            'password.required' => 'Password harus diisi.',
        ]);

        if (!Auth::attempt($kredensial)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah.');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->peran !== 'ketua_rw' || !$user->rukun_warga_id) {
            Auth::logout();

            return redirect()->route('rw.login')
                ->with('error', 'Akun ini bukan akun ketua RW atau belum terhubung ke RW.');
        }

        return redirect()->route('rw.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('rw.login')->with('success', 'Anda berhasil logout.');
    }

    public function dashboard()
    {
        $user = $this->userRw();
        $rw   = RukunWarga::find($user->rukun_warga_id);

        $jumlahMenunggu = $this->queryPengajuan($user)
            ->where('status', Pengajuan::STATUS_MENUNGGU_RW)
            ->count();

        $jumlahWarga = Penduduk::aktif()
            ->whereHas('kartuKeluarga', fn ($q) => $q->where('rukun_warga_id', $user->rukun_warga_id))
            ->count();

        $jumlahPendaftar = $this->queryPendaftarPending($user)->count();
        $jumlahPengajuanMenunggu = $jumlahMenunggu;

        return view('rw.dashboard', compact(
            'user', 'rw', 'jumlahMenunggu', 'jumlahWarga', 'jumlahPendaftar'
        ));
    }

    public function pengajuan(Request $request)
    {
        $user = $this->userRw();
        $rw   = RukunWarga::find($user->rukun_warga_id);

        // Validasi jenis — default 'lahir' kalau kosong/invalid
        $daftarJenis = ['tambah_anggota', 'masuk', 'keluar', 'meninggal'];
        $jenis = $request->query('jenis', 'tambah_anggota');
        if (!in_array($jenis, $daftarJenis)) {
            $jenis = 'tambah_anggota';
        }

        $menunggu = $this->queryPengajuan($user)
            ->where('jenis', $jenis)
            ->where('status', Pengajuan::STATUS_MENUNGGU_RW)
            ->latest()
            ->get();

        $riwayat = $this->queryPengajuan($user)
            ->where('jenis', $jenis)
            ->whereIn('status', [Pengajuan::STATUS_SELESAI, Pengajuan::STATUS_DITOLAK_RW])
            ->latest('diproses_at')
            ->take(20)
            ->get();

            $jumlahPerJenis = [];
            foreach ($daftarJenis as $j) {
            $jumlahPerJenis[$j] = $this->queryPengajuan($user)
            ->where('jenis', $j)
            ->where('status', Pengajuan::STATUS_MENUNGGU_RW)
            ->count();
    }

        $jumlahPengajuanMenunggu = array_sum($jumlahPerJenis);
        $jumlahPendaftar = $this->queryPendaftarPending($user)->count();

        return view('rw.pengajuan', compact(
            'user', 'rw', 'jenis', 'daftarJenis', 'menunggu', 'riwayat', 'jumlahPerJenis', 'jumlahPengajuanMenunggu', 'jumlahPendaftar'
        ));
    }

    public function verifikasi()
    {
        $user = $this->userRw();
        $rw   = RukunWarga::find($user->rukun_warga_id);

        $pendaftarPending = $this->queryPendaftarPending($user)
            ->with(['kartuKeluarga.kepala'])
            ->latest()
            ->get();

        $riwayatVerifikasi = User::where('peran', 'warga')
            ->whereIn('status_verifikasi', ['terverifikasi', 'ditolak'])
            ->where('verified_by', $user->id)
            ->with(['kartuKeluarga.kepala'])
            ->whereNotNull('verified_at')
            ->latest('verified_at')
            ->take(20)
            ->get();

        $jumlahPendaftar = $pendaftarPending->count();
        $jumlahPengajuanMenunggu = $this->queryPengajuan($user)
        ->where('status', Pengajuan::STATUS_MENUNGGU_RW)
        ->count();

        return view('rw.verifikasi', compact(
            'user', 'rw', 'pendaftarPending', 'riwayatVerifikasi', 'jumlahPendaftar', 'jumlahPengajuanMenunggu'
        ));
    }

    // ============================================================
    // HELPER: Query pendaftar pending (dipakai 3 method di atas)
    // ============================================================

    private function queryPendaftarPending($user)
    {
        return User::where('peran', 'warga')
            ->where('status_verifikasi', 'pending')
            ->whereHas('kartuKeluarga', fn ($q) => $q->where('rukun_warga_id', $user->rukun_warga_id));
    }

    //Verifikasi User
    public function verifikasiAkun(User $user)
    {
        $rw = $this->userRw();

        // Pastikan RW hanya verifikasi warga di wilayahnya
        abort_unless(
            $user->kartuKeluarga?->rukun_warga_id === $rw->rukun_warga_id,
            403,
            'Anda tidak berhak memverifikasi warga di luar RW Anda.'
        );

        // Pastikan warga ini memang masih pending
        abort_unless($user->isPending(), 400, 'Akun ini sudah diproses sebelumnya.');

        $user->update([
            'status_verifikasi' => 'terverifikasi',
            'verified_at'       => now(),
            'verified_by'       => $rw->id,
        ]);

        return back()->with('success', "Akun {$user->nama} berhasil diverifikasi.");
    }

    

    public function tolakAkun(Request $request, User $user)
    {
        $rw = $this->userRw();

        abort_unless(
            $user->kartuKeluarga?->rukun_warga_id === $rw->rukun_warga_id,
            403,
            'Anda tidak berhak memverifikasi warga di luar RW Anda.'
        );

        abort_unless($user->isPending(), 400, 'Akun ini sudah diproses sebelumnya.');

        $request->validate([
            'alasan_penolakan' => 'required|string|max:255',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($user, $request, $rw) {

            // 1. Hapus semua Penduduk — NIK bebas, bisa daftar ulang
            $user->kartuKeluarga?->penduduks()->delete();

            // 2. Hapus KK — No. KK bebas, bisa daftar ulang
            $user->kartuKeluarga?->delete();

            // 3. Pertahankan User — untuk riwayat & agar warga tahu alasan
            $user->update([
                'status_verifikasi' => 'ditolak',
                'alasan_penolakan'  => $request->alasan_penolakan,
                'verified_at'       => now(),
                'verified_by'       => $rw->id,
                'rukun_warga_id'    => null,   // bersihkan relasi RW
            ]);
        });

        return back()->with('success', "Pendaftaran akun {$user->nama} ditolak.");
    }

    /* ---------- Validasi pengajuan ---------- */

    public function setujui(Request $request, $id)
    {
        $user = $this->userRw();

        $pengajuan = $this->queryPengajuan($user)
            ->where('status', Pengajuan::STATUS_MENUNGGU_RW)
            ->findOrFail($id);

        $jenis = $pengajuan->jenis;

        // 1. Validasi tambah_anggota & pindah masuk
        if (in_array($jenis, ['tambah_anggota', 'masuk'])) {
            $nik = $pengajuan->data['nik'] ?? null;

            if ($nik && Penduduk::where('nik', $nik)->exists()) {
                return back()->with('error', 'NIK sudah terdaftar di sistem, pengajuan tidak bisa disetujui. Silakan tolak dan minta warga memperbaiki data.');
            }
        }

        // 2. Validasi meninggal & pindah keluar dan cek alih Kepala Keluarga)
        $perluPengganti = false;
        $pengganti = null;

        if (in_array($jenis, ['meninggal', 'keluar'])) {
            if (!$pengajuan->penduduk) {
                return back()->with('error', 'Data penduduk pada pengajuan ini tidak ditemukan.');
            }

            if ($pengajuan->penduduk->status_kependudukan !== 'aktif') {
                return back()->with('error', 'Penduduk ini sudah tidak berstatus aktif. Silakan tolak pengajuan ini.');
            }

            // Deteksi apakah yang meninggal/keluar adalah Kepala Keluarga
            if ($pengajuan->penduduk->hubungan_keluarga === 'Kepala Keluarga') {
                $sisaAnggota = Penduduk::where('kartu_keluarga_id', $pengajuan->kartu_keluarga_id)
                    ->where('id', '!=', $pengajuan->penduduk_id)
                    ->where('status_kependudukan', 'aktif')
                    ->get();

                if ($sisaAnggota->isNotEmpty()) {
                    $perluPengganti = true;

                    // RW wajib memilih salah satu anggota aktif yang tersisa
                    $request->validate([
                        'pengganti_kepala_id' => 'required|integer',
                    ], [
                        'pengganti_kepala_id.required' => 'Wajib memilih Kepala Keluarga pengganti karena masih ada anggota aktif di KK ini.',
                    ]);

                    $pengganti = $sisaAnggota->firstWhere('id', (int) $request->pengganti_kepala_id);

                    if (!$pengganti) {
                        return back()->with('error', 'Kepala Keluarga pengganti yang dipilih tidak valid atau bukan anggota aktif di KK ini.');
                    }
                }
            }
        }

        // 3. Eksekusi transaksi database
        $pesanTambahan = '';

        DB::transaction(function () use ($pengajuan, $user, $jenis, $perluPengganti, $pengganti, &$pesanTambahan) {
            if (in_array($jenis, ['meninggal', 'keluar'])) {
                $statusBaru = $jenis === 'meninggal' ? 'meninggal' : 'pindah';
                $pendudukLama = $pengajuan->penduduk;

                // Update status penduduk lama
                $pendudukLama->update(['status_kependudukan' => $statusBaru]);

                // Proses alih Kepala Keluarga jika yang keluar/meninggal adalah Kepala Keluarga
                if ($pendudukLama->hubungan_keluarga === 'Kepala Keluarga') {
                    $kk = $pengajuan->kartuKeluarga;
                    $akunKk = $kk->user;

                    if ($perluPengganti && $pengganti) {
                        // Naikkan anggota terpilih menjadi Kepala Keluarga baru
                        $pengganti->update(['hubungan_keluarga' => 'Kepala Keluarga']);

                        // Reset password & perbarui nama pemilik akun KK
                        $passwordBaru = Str::random(8);
                        if ($akunKk) {
                            $akunKk->update([
                                'nama'     => $pengganti->nama_lengkap,
                                'password' => Hash::make($passwordBaru),
                            ]);
                        }

                        $pesanTambahan = " Kepala Keluarga dialihkan ke {$pengganti->nama_lengkap}. Password baru akun KK (serahkan setelah verifikasi KTP/KK): {$passwordBaru}";
                    } else {
                        // Skenario 2: KK tinggal sendiri (tidak ada anggota aktif tersisa)
                        $pesanTambahan = " Tidak ada anggota aktif tersisa; akun KK ini otomatis berstatus arsip (terkunci).";
                    }
                }
            } else {
                // tambah_anggota & pindah masuk
                Penduduk::create(array_merge(
                    Arr::only($pengajuan->data, [
                        'nik', 'nama_lengkap', 'hubungan_keluarga', 'jenis_kelamin',
                        'tempat_lahir', 'tanggal_lahir', 'agama', 'pendidikan',
                        'pekerjaan', 'status_perkawinan',
                    ]),
                    [
                        'kartu_keluarga_id'   => $pengajuan->kartu_keluarga_id,
                        'status_kependudukan' => 'aktif',
                    ]
                ));
            }

            $pengajuan->update([
                'status'        => Pengajuan::STATUS_SELESAI,
                'diproses_oleh' => $user->id,
                'diproses_at'   => now(),
            ]);
        });

        return back()->with('success', 'Pengajuan berhasil disetujui.' . $pesanTambahan);
    }

    public function tolak(Request $request, $id)
    {
        $user = $this->userRw();

        $request->validate([
            'catatan_rw' => 'required|string|max:255',
        ], [
            'catatan_rw.required' => 'Alasan penolakan harus diisi.',
        ]);

        $pengajuan = $this->queryPengajuan($user)
            ->where('status', Pengajuan::STATUS_MENUNGGU_RW)
            ->findOrFail($id);

        $pengajuan->update([
            'status'        => Pengajuan::STATUS_DITOLAK_RW,
            'catatan_rw'    => $request->catatan_rw,
            'diproses_oleh' => $user->id,
            'diproses_at'   => now(),
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }

    /* ---------- Helper ---------- */
    private function queryPengajuan($user)
    {
        return Pengajuan::with(['kartuKeluarga.kepala', 'kartuKeluarga.anggotaAktif', 'penduduk'])
            ->whereIn('jenis', self::JENIS_RW)
            ->whereHas('kartuKeluarga', fn ($q) => $q->where('rukun_warga_id', $user->rukun_warga_id));
    }

    private function userRw()
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->peran === 'ketua_rw' && $user->rukun_warga_id,
            403,
            'Halaman ini khusus ketua RW.'
        );

        return $user;
    }

}