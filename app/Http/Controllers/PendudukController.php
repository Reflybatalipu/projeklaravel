<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use App\Models\User;
use App\Models\RukunWarga;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Pengajuan;
use App\Http\Controllers\redirect;

class PendudukController extends Controller
{
    //Reza Edit
    public function beranda()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);

        $kk = $user->kartuKeluarga()->with('rw')->first();
        $penduduk = $kk->kepala()->first();

        $lengkap = $kk && $penduduk
            && $kk->rukun_warga_id
            && $kk->alamat  
            && $penduduk->jenis_kelamin
            && $penduduk->tempat_lahir
            && $penduduk->tanggal_lahir
            && $penduduk->agama
            && $penduduk->pendidikan
            && $penduduk->pekerjaan
            && $penduduk->status_perkawinan;

        $anggotaKeluarga = $kk
            ? Penduduk::where('kartu_keluarga_id', $kk->id)
                ->where('hubungan_keluarga', '!=', 'Kepala Keluarga')
                ->orderBy('tanggal_lahir', 'asc')
                ->get()
            : collect();
        
        return view('penduduk.dashboard', compact('user', 'kk', 'penduduk', 'lengkap', 'anggotaKeluarga')); 
    }

    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);
    
        $kk = $user->kartuKeluarga()->firstOrFail();
        $penduduk = $kk->kepala()->firstOrFail();
        $daftarRw = RukunWarga::orderBy('nomor_rw')->get(); 

        return view('penduduk.profil', compact('kk', 'penduduk', 'daftarRw'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);

        $validasi = $request->validate([
            'nama_lengkap'      => 'required|string|max:100',
            'rukun_warga_id'    => 'required|exists:rukun_wargas,id',
            'alamat'            => 'required|string|max:255',
            'jenis_kelamin'     => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date|before_or_equal:today',
            'agama'             => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'pendidikan'        => 'required|in:Tidak Sekolah,SD,SMP,SMA,D1,D2,D3,S1,S2,S3',
            'pekerjaan'         => 'required|in:Belum Bekerja,Pelajar/Mahasiswa,Ibu Rumah Tangga,Petani,Buruh,Karyawan Swasta,PNS,TNI,POLRI,Wiraswasta,Pedagang,Sopir,Nelayan,Lainnya',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
        ], [
            'nama_lengkap.required'         => 'Nama lengkap harus diisi.',
            'rukun_warga_id.required'       => 'RW harus dipilih.',
            'rukun_warga_id.exists'         => 'RW yang dipilih tidak valid.',
            'alamat.required'               => 'Alamat harus diisi.',
            'jenis_kelamin.required'        => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in'              => 'Jenis kelamin tidak valid.',
            'tempat_lahir.required'         => 'Tempat lahir harus diisi.',
            'tanggal_lahir.required'        => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date'            => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'agama.required'                => 'Agama harus dipilih.',
            'agama.in'                      => 'Agama tidak valid.',
            'pendidikan.required'           => 'Pendidikan harus dipilih.',
            'pendidikan.in'                 => 'Pendidikan tidak valid.',
            'pekerjaan.required'            => 'Pekerjaan harus dipilih.',
            'pekerjaan.in'                  => 'Pekerjaan tidak valid.',
            'status_perkawinan.required'    => 'Status perkawinan harus dipilih.',
            'status_perkawinan.in'          => 'Status perkawinan tidak valid.',
        ]);

        $kk = $user->kartuKeluarga()->firstOrFail();
        $penduduk = $kk->kepala()->firstOrFail();

        DB::transaction(function () use ($validasi, $kk, $penduduk) {
            $kk->update([
                'rukun_warga_id' => $validasi['rukun_warga_id'],
                'alamat'         => $validasi['alamat'],
            ]);

            $penduduk->update([
                'nama_lengkap'      => $validasi['nama_lengkap'],
                'jenis_kelamin'     => $validasi['jenis_kelamin'],
                'tempat_lahir'      => $validasi['tempat_lahir'],
                'tanggal_lahir'     => $validasi['tanggal_lahir'],
                'agama'             => $validasi['agama'],
                'pendidikan'        => $validasi['pendidikan'],
                'pekerjaan'         => $validasi['pekerjaan'],
                'status_perkawinan' => $validasi['status_perkawinan'],
            ]);
        });
        if (!$kk || !$kk->kepala) {
            return redirect()->route('beranda.penduduk')
                ->with('error', 'Kartu Keluarga ini sudah nonaktif (arsip) atau Kepala Keluarga belum tersedia.');
        }

        return redirect()->route('beranda.penduduk')->with('success', 'Data berhasil disimpan.');
    }

    // REFLY TAMBAH ANGGOTA KELUARGA
    public function tambahAnggotaKeluarga()
    {
        
    /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);

        $kk = $user->kartuKeluarga()->with('rw', 'kepala')->first();

         if (!$kk) {
            return redirect('penduduk/dashboard')->with('error', 'Silakan lengkapi biodata Kepala Keluarga terlebih dahulu.');
        }
        $penduduk = $kk->kepala;

        if (!$kk || !$kk->kepala) {
            return redirect()->route('beranda.penduduk')->with('error', 'Kartu Keluarga ini sudah nonaktif (arsip) atau Kepala Keluarga belum tersedia.');
        }
        return view('penduduk/tambah_anggota', compact('user', 'kk', 'penduduk'));
    }

    public function simpanAnggotaKeluarga(Request $data)
    {
            $validasi = $data->validate(
            [
                'nik'               => 'nullable|digits:16|unique:penduduks,nik',
                'nama_lengkap'      => 'required|string|max:100',
                'hubungan_keluarga' => 'required|string|max:50',
                'jenis_kelamin'     => 'required|in:Laki-laki,Perempuan',
                'tempat_lahir'      => 'required|string|max:100',
                'tanggal_lahir'     => 'required|date|before_or_equal:today',
                'agama'             => 'required|string|max:30',
                'pendidikan'        => 'required|string|max:50',
                'pekerjaan'         => 'required|string|max:50',
                'status_perkawinan' => 'required|string|max:30',
            ],
            [
                'required'        => ':attribute wajib diisi.',
                'digits'          => ':attribute harus berupa :digits digit angka.',
                'unique'          => ':attribute sudah terdaftar di sistem.',
                'string'          => ':attribute harus berupa teks.',
                'max'             => ':attribute maksimal :max karakter.',
                'in'              => ':attribute tidak valid.',
                'date'            => ':attribute harus berupa tanggal yang valid.',
                'before_or_equal' => ':attribute tidak boleh melebihi tanggal hari ini.',
            ],
            [
                'nik'               => 'NIK',
                'nama_lengkap'      => 'Nama Lengkap',
                'hubungan_keluarga' => 'Hubungan Keluarga',
                'jenis_kelamin'     => 'Jenis Kelamin',
                'tempat_lahir'      => 'Tempat Lahir',
                'tanggal_lahir'     => 'Tanggal Lahir',
                'agama'             => 'Agama',
                'pendidikan'        => 'Pendidikan',
                'pekerjaan'         => 'Pekerjaan',
                'status_perkawinan' => 'Status Perkawinan',
            ]
        );

        // ini untuk mengambil ID Kartu Keluarga dari akun KK yang sedang login
        $kk = KartuKeluarga::where('user_id', Auth::id())->first();

        if (!$kk) {
            return back()->with('error', 'Silakan lengkapi biodata Kepala Keluarga terlebih dahulu.');
        }

        /// Simpan ke tabel staging pengajuans untuk divalidasi RW
        Pengajuan::create([
            'kartu_keluarga_id' => $kk->id,
            'jenis'             => 'tambah_anggota',
            'penduduk_id'       => null,
            'data'              => $validasi,
            'keterangan'        => $data->keterangan ?? 'Pengajuan tambah anggota keluarga baru',
            'status'            => 'menunggu_rw',
        ]);
        if (!$kk || !$kk->kepala) {
            return redirect()->route('beranda.penduduk')->with('error', 'Kartu Keluarga ini sudah nonaktif (arsip) atau Kepala Keluarga belum tersedia.');
        }

        return redirect()->route('beranda.penduduk')
            ->with('success', 'Pengajuan tambah anggota berhasil dikirim dan menunggu validasi RW!')
            ->with('tab', 'keluarga');
    }

    public function editAnggotaK($idnya)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);

        $kk = $user->kartuKeluarga()->firstOrFail();

        $anggota = Penduduk::where('id', $idnya)
            ->where('kartu_keluarga_id', $kk->id)
            ->where('hubungan_keluarga', '!=', 'Kepala Keluarga')
            ->firstOrFail();

        if ($anggota->status_kependudukan !== 'aktif') {
            return redirect()->route('beranda.penduduk')
                ->with('error', 'Data anggota yang sudah pindah atau meninggal tidak dapat diubah.')
                ->with('tab', 'keluarga');
        }
        if (!$kk || !$kk->kepala) {
            return redirect()->route('beranda.penduduk')->with('error', 'Kartu Keluarga ini sudah nonaktif (arsip) atau Kepala Keluarga belum tersedia.');
        }

        return view('penduduk.edit_anggota', compact('user', 'kk', 'anggota'));
    }

    public function updateAnggotaK(Request $request, $idnya)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);

        $kk = $user->kartuKeluarga()->firstOrFail();
        if (!$kk || !$kk->kepala) {
            return redirect()->route('beranda.penduduk')->with('error', 'Kartu Keluarga ini sudah nonaktif (arsip) atau Kepala Keluarga belum tersedia.');
        }
        $anggota = Penduduk::where('id', $idnya)
            ->where('kartu_keluarga_id', $kk->id)
            ->where('hubungan_keluarga', '!=', 'Kepala Keluarga')
            ->firstOrFail();

        if ($anggota->status_kependudukan !== 'aktif') {
            return redirect()->route('beranda.penduduk')
                ->with('error', 'Data anggota yang sudah tidak aktif terkunci.')
                ->with('tab', 'keluarga');
        }

        $validasi = $request->validate(
            [
            // Ganti baris aturan 'nik' di dalam $request->validate(...) menjadi:
                'nik' => $anggota->nik ? 'nullable' : 'nullable|digits:16|unique:penduduks,nik,' . $anggota->id,    
                'nama_lengkap'      => 'required|string|max:100',
                'hubungan_keluarga' => 'required|string|max:50',
                'jenis_kelamin'     => 'required|in:Laki-laki,Perempuan',
                'tempat_lahir'      => 'required|string|max:100',
                'tanggal_lahir'     => 'required|date|before_or_equal:today',
                'agama'             => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
                'pendidikan'        => 'required|in:Tidak Sekolah,SD,SMP,SMA,D1,D2,D3,S1,S2,S3',
                'pekerjaan'         => 'required|string|max:50',
                'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            ],
            [
                'required'        => ':attribute wajib diisi.',
                'digits'          => ':attribute harus berupa :digits digit angka.',
                'unique'          => ':attribute sudah terdaftar di sistem.',
                'string'          => ':attribute harus berupa teks.',
                'max'             => ':attribute maksimal :max karakter.',
                'in'              => ':attribute tidak valid.',
                'date'            => ':attribute harus berupa tanggal yang valid.',
                'before_or_equal' => ':attribute tidak boleh melebihi tanggal hari ini.',
            ],
            [
                'nik'               => 'NIK',
                'nama_lengkap'      => 'Nama Lengkap',
                'hubungan_keluarga' => 'Hubungan Keluarga',
                'jenis_kelamin'     => 'Jenis Kelamin',
                'tempat_lahir'      => 'Tempat Lahir',
                'tanggal_lahir'     => 'Tanggal Lahir',
                'agama'             => 'Agama',
                'pendidikan'        => 'Pendidikan',
                'pekerjaan'         => 'Pekerjaan',
                'status_perkawinan' => 'Status Perkawinan',
            ]
        );
        if ($anggota->nik) {
            unset($validasi['nik']);
        }

        $anggota->update($validasi);

        return redirect()->route('beranda.penduduk')
            ->with('success', 'Data anggota keluarga berhasil diperbarui!')
            ->with('tab', 'keluarga');
    }

    // 1. Menampilkan halaman Mutasi (4 Tab) dan Riwayat Pengajuan KK
    public function mutasi()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);

        $kk = KartuKeluarga::where('user_id', Auth::id())->first();

        if (!$kk) {
            return redirect()->route('beranda.penduduk')
                ->with('error', 'Silakan lengkapi biodata Kepala Keluarga terlebih dahulu.');
        }

        // yang  ini untuk menampilkan daftar anggota aktif di KK
        $anggotaAktif = $kk->anggotaAktif()->get();

        // ini untuk menampilkan Riwayat pengajuan mutasi milik KK ini
        $riwayatMutasi = Pengajuan::with('penduduk')
            ->where('kartu_keluarga_id', $kk->id)
            ->latest()
            ->get();

        return view('penduduk.mutasi', compact('kk', 'anggotaAktif', 'riwayatMutasi'));
    }

    // 2. Memproses penyimpanan dari salah satu dari 4 Tab Mutasi
    public function simpanMutasi(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isWarga(), 403);

        $kk = $user->kartuKeluarga()->firstOrFail();
        if (!$kk || !$kk->kepala) {
            return redirect()->route('beranda.penduduk')->with('error', 'Kartu Keluarga ini sudah nonaktif (arsip) atau Kepala Keluarga belum tersedia.');
        }
        $request->validate([
            'jenis' => 'required|in:masuk,keluar,meninggal',
        ]);

        $jenis = $request->jenis;
        $pendudukId = null;
        $dataJson = [];

        $pesanError = [
            'required'        => ':attribute wajib diisi.',
            'digits'          => ':attribute harus berupa :digits digit angka.',
            'unique'          => ':attribute sudah terdaftar di sistem.',
            'in'              => ':attribute tidak valid.',
            'date'            => ':attribute harus berupa tanggal yang valid.',
            'before_or_equal' => ':attribute tidak boleh melebihi tanggal hari ini.',
            'exists'          => ':attribute yang dipilih tidak valid.',
        ];

        
        // --- TAB 2: PINDAH MASUK (PENDATANG BARU - NIK WAJIB) ---
        if ($jenis === 'masuk') {
            $validasi = $request->validate([
                'nik'               => 'required|digits:16|unique:penduduks,nik',
                'nama_lengkap'      => 'required|string|max:100',
                'hubungan_keluarga' => 'required|string|max:50',
                'jenis_kelamin'     => 'required|in:Laki-laki,Perempuan',
                'tempat_lahir'      => 'required|string|max:100',
                'tanggal_lahir'     => 'required|date|before_or_equal:today',
                'agama'             => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
                'pendidikan'        => 'required|in:Tidak Sekolah,SD,SMP,SMA,D1,D2,D3,S1,S2,S3',
                'pekerjaan'         => 'required|string|max:50',
                'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
                'alamat_asal'       => 'required|string|max:255',
                'tanggal_mutasi'    => 'required|date|before_or_equal:today',
                'keterangan'        => 'nullable|string|max:255',
            ], $pesanError, [
                'nik'               => 'NIK',
                'nama_lengkap'      => 'Nama Lengkap',
                'hubungan_keluarga' => 'Hubungan Keluarga',
                'jenis_kelamin'     => 'Jenis Kelamin',
                'tempat_lahir'      => 'Tempat Lahir',
                'tanggal_lahir'     => 'Tanggal Lahir',
                'agama'             => 'Agama',
                'pendidikan'        => 'Pendidikan',
                'pekerjaan'         => 'Pekerjaan',
                'status_perkawinan' => 'Status Perkawinan',
                'alamat_asal'       => 'Alamat Asal',
                'tanggal_mutasi'    => 'Tanggal Pindah Masuk',
            ]);

            $dataJson = $validasi;
            unset($dataJson['keterangan']);
        }

        // --- TAB 2: PINDAH KELUAR (PILIH ANGGOTA AKTIF) ---
        elseif ($jenis === 'keluar') {
            $validasi = $request->validate([
                'penduduk_id'    => 'required|exists:penduduks,id',
                'tanggal_mutasi' => 'required|date|before_or_equal:today',
                'alamat_tujuan'  => 'required|string|max:255',
                'keterangan'     => 'nullable|string|max:255',
            ], $pesanError, [
                'penduduk_id'    => 'Anggota Keluarga',
                'tanggal_mutasi' => 'Tanggal Pindah Keluar',
                'alamat_tujuan'  => 'Alamat Tujuan',
            ]);

            $anggota = Penduduk::where('id', $validasi['penduduk_id'])
                ->where('kartu_keluarga_id', $kk->id)
                ->firstOrFail();

            // Cegah pengajuan ganda jika anggota ini masih menunggu validasi RW
            $sudahAda = Pengajuan::where('penduduk_id', $anggota->id)
                ->where('status', 'menunggu_rw')
                ->exists();

            if ($sudahAda) {
                return back()->with('error', 'Anggota tersebut masih memiliki pengajuan mutasi yang menunggu validasi RW.')
                            ->with('tab', 'keluar');
            }

            $pendudukId = $anggota->id;
            $dataJson = [
                'tanggal_mutasi' => $validasi['tanggal_mutasi'],
                'alamat_tujuan'  => $validasi['alamat_tujuan'],
            ];
        }

        // --- TAB 2: MENINGGAL (PILIH ANGGOTA AKTIF) ---
        elseif ($jenis === 'meninggal') {
            $validasi = $request->validate([
                'penduduk_id'      => 'required|exists:penduduks,id',
                'tanggal_mutasi'   => 'required|date|before_or_equal:today',
                'tempat_meninggal' => 'required|string|max:100',
                'keterangan'       => 'nullable|string|max:255',
            ], $pesanError, [
                'penduduk_id'      => 'Anggota Keluarga',
                'tanggal_mutasi'   => 'Tanggal Meninggal',
                'tempat_meninggal' => 'Tempat Meninggal',
            ]);

            $anggota = Penduduk::where('id', $validasi['penduduk_id'])
                ->where('kartu_keluarga_id', $kk->id)
                ->firstOrFail();

            $sudahAda = Pengajuan::where('penduduk_id', $anggota->id)
                ->where('status', 'menunggu_rw')
                ->exists();

            if ($sudahAda) {
                return back()->with('error', 'Anggota tersebut masih memiliki pengajuan mutasi yang menunggu validasi RW.')
                            ->with('tab', 'meninggal');
            }

            $pendudukId = $anggota->id;
            $dataJson = [
                'tanggal_mutasi'   => $validasi['tanggal_mutasi'],
                'tempat_meninggal' => $validasi['tempat_meninggal'],
            ];
        }

        Pengajuan::create([
            'kartu_keluarga_id' => $kk->id,
            'jenis'             => $jenis,
            'penduduk_id'       => $pendudukId,
            'data'              => $dataJson,
            'keterangan'        => $request->keterangan,
            'status'            => 'menunggu_rw',
        ]);

        return back()
            ->with('success', 'Pengajuan mutasi berhasil dikirim dan sedang menunggu validasi RW.')
            ->with('tab', $jenis);
    }

    
}
