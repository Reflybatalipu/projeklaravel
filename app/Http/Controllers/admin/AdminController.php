<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Pengajuan;
use App\Models\RukunWarga;
use App\Models\User;
use App\Models\ProfilKelurahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\Validation\Rule;
use Dompdf\Dompdf;
use Dompdf\Options;

class AdminController extends Controller
{
    private const KETERANGAN = 'Rekap ini menghitung pengajuan warga yang masuk selama bulan berjalan, dikelompokkan per RW berdasarkan Kartu Keluarga pengaju, dan dirinci menurut jenis pengajuan. Total mencakup semua status pengajuan.';

    public function tambah_rw(Request $request)
    {
        $data = $request->validate([
            'nomor_rw' => ['required', 'digits_between:1,3', Rule::unique(RukunWarga::class, 'nomor_rw')],
        ], [
            'nomor_rw.required'       => 'Nomor RW wajib diisi.',
            'nomor_rw.digits_between' => 'Nomor RW harus berupa angka (maksimal 3 digit).',
            'nomor_rw.unique'         => 'Nomor RW sudah terdaftar.',
        ]);

        RukunWarga::create([
            'nomor_rw'   => $data['nomor_rw'],
            'nama_ketua' => null,   // ← belum ditunjuk
        ]);

        return redirect()->route('user_rw')->with('success', 'RW berhasil dibuat! Silakan tunjuk ketua melalui tombol Edit.');
    }

    //update rw
    public function update_rw(Request $request, $id)
    {
        $rw = RukunWarga::findOrFail($id);
        $akun = User::where('peran', 'ketua_rw')->where('rukun_warga_id', $rw->id)->first();

        $request->validate([
            'nomor_rw'    => ['required', 'digits_between:1,3', Rule::unique(RukunWarga::class, 'nomor_rw')->ignore($rw->id)],
            'penduduk_id' => [
                // wajib hanya kalau RW ini belum punya akun
                Rule::requiredIf(!$akun),
                'nullable',
                Rule::exists(User::class, 'id')->where('peran', 'warga'),
                function ($attribute, $value, $fail) use ($rw) {
                    $warga = User::with('kartuKeluarga.rw')->find($value);
                    $rwWarga = $warga?->kartuKeluarga?->rw;

                    if ($rwWarga && $rwWarga->id !== $rw->id) {
                        $fail("Warga ini terdaftar di RW {$rwWarga->nomor_rw}, tidak bisa menjadi ketua RW lain.");
                    } elseif ($warga && RukunWarga::where('nama_ketua', $warga->nama)->where('id', '!=', $rw->id)->exists()) {
                        $fail('Warga ini sudah menjadi ketua RW lain.');
                    }
                },
            ],
            'username'    => ['required', 'string', 'max:255', Rule::unique(User::class, 'username')->ignore($akun?->id)],
            // wajib hanya kalau RW ini belum punya akun
            'password'    => [Rule::requiredIf(!$akun), 'nullable', 'string', 'min:8'],
        ], [
            'nomor_rw.required'       => 'Nomor RW wajib diisi.',
            'nomor_rw.digits_between' => 'Nomor RW harus berupa angka (maksimal 3 digit).',
            'nomor_rw.unique'         => 'Nomor RW sudah terdaftar.',
            'penduduk_id.required'    => 'Ketua RW wajib dipilih.',
            'penduduk_id.exists'      => 'Penduduk yang dipilih tidak ditemukan.',
            'username.required'       => 'Username wajib diisi.',
            'username.unique'         => 'Username sudah dipakai.',
            'password.required'       => 'Password wajib diisi.',
            'password.min'            => 'Password minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($request, $rw, $akun) {
        $ketuaLama = $rw->nama_ketua;    
        $nama = $request->filled('penduduk_id')
                ? User::findOrFail($request->penduduk_id)->nama
                : $rw->nama_ketua;
                
            if ($nama && $nama !== $ketuaLama) {
                \App\Models\RiwayatKetuaRw::create([
                    'rukun_warga_id'  => $rw->id,
                    'nama_ketua_lama' => $ketuaLama,
                    'nama_ketua_baru' => $nama,
                    'diubah_oleh'     => Auth::id(),
                ]);
            }

            $rw->update([
                'nomor_rw'   => $request->nomor_rw,
                'nama_ketua' => $nama,
            ]);

            $user = $akun ?? new User(['peran' => 'ketua_rw', 'rukun_warga_id' => $rw->id, 'status_verifikasi' => 'terverifikasi', 'verified_at' => now(), 'verified_by' => Auth::id()]);
            $user->nama = $nama;
            $user->username = $request->username;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
        });

        return redirect()->route('user_rw')->with('success', 'Data berhasil diperbarui!');
    }

    // //hapus rw
    // public function hapus_rw($id)
    // {
    //     $rw = RukunWarga::findOrFail($id);

    //     DB::transaction(function () use ($rw) {
    //         // hapus akun ketua dulu, baru RW-nya
    //         User::where('peran', 'ketua_rw')->where('rukun_warga_id', $rw->id)->delete();
    //         $rw->delete();
    //     });

    //     return redirect()->route('user_rw')->with('success', 'RW dan akun ketuanya berhasil dihapus!');
    // }

    //akun rw
    public function user_rw()
    {
        $rw = RukunWarga::with(['riwayatKetua.admin'])->orderBy('nomor_rw')->get();
        $akun = User::where('peran', 'ketua_rw')->get()->keyBy('rukun_warga_id');
        $penduduk = User::where('peran', 'warga')->orderBy('nama')->get();
        

        return view('admin.user_rw', compact('rw', 'akun', 'penduduk'));
    }

    // akun warga
    public function akun_warga(Request $request)
    {
        $cari = $request->query('cari');

        $warga = User::with(['kartuKeluarga.rw', 'kartuKeluarga.kepala'])
            ->where('peran', 'warga')
            ->where('status_verifikasi', 'terverifikasi')
            ->when($cari, function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('username', 'like', "%{$cari}%")
                    ->orWhereHas('kartuKeluarga.kepala', fn($k) => $k->where('nik', 'like', "%{$cari}%"));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $dipilih = $request->query('reset')
            ? User::with('kartuKeluarga.kepala')->where('peran', 'warga')->findOrFail($request->query('reset'))
            : null;

        $rw = RukunWarga::all();

        return view('admin.akun_warga', compact('warga', 'dipilih', 'rw'));
    }

    // reset password warga
    public function reset_password_warga(Request $request, $id)
    {
        $request->validate(['password' => 'required|string|min:8']);

        $user = User::where('peran', 'warga')->findOrFail($id);
        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('akun_warga')->with('success', "Password {$user->nama} berhasil direset.");
    }


    //rekap per rw
    public static function rekapPerRw()
    {
        return RukunWarga::orderBy('nomor_rw')->get()->map(fn($rw) => [
            'nama'  => 'RW' . $rw->nomor_rw,
            'total' => Pengajuan::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->whereHas('kartuKeluarga', fn($q) => $q->where('rukun_warga_id', $rw->id))
                ->count(),
        ]);
    }




    //ubah password
    public function ubah_password()
    {
        return view('admin.ubah_password');
    }

    //simpan password
    public function simpan_password(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|current_password',
            'password'      => 'required|string|min:8|confirmed',
        ], [
            'password_lama.required'         => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama salah.',
            'password.required'              => 'Password baru wajib diisi.',
            'password.min'                   => 'Password baru minimal 8 karakter.',
            'password.confirmed'             => 'Konfirmasi password tidak cocok.',
        ]);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return redirect()->route('ubah_password')->with('success', 'Password berhasil diganti.');
    }

    //halaman rekap (pratinjau pdf)
    public function rekap()
    {
        return view('admin.rekap', [
            'periode' => now()->locale('id')->translatedFormat('F Y'),
        ]);
    }

    //rekap pdf (pratinjau dan unduh)
    public function rekap_pdf(Request $request)
    {
        $label = fn($t) => str_replace(' Rw', ' RW', ucwords(str_replace('_', ' ', $t)));

        $data = Pengajuan::select('id', 'jenis', 'status', 'kartu_keluarga_id')
            ->with('kartuKeluarga:id,rukun_warga_id')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();

        $jenis  = $data->pluck('jenis')->unique()->sort()->values();
        $status = $data->pluck('status')->unique()->sort()->values();

        $detail = [
            'jenis'      => $jenis->mapWithKeys(fn($j) => [$j => $label($j)]),
            'status'     => $status->mapWithKeys(fn($s) => [$s => $label($s)]),
            'per_status' => $status->mapWithKeys(fn($s) => [$s => $data->where('status', $s)->count()]),
            'baris'      => RukunWarga::orderBy('nomor_rw')->get()->map(function ($rw) use ($data, $jenis) {
                $milik = $data->filter(fn($p) => $p->kartuKeluarga?->rukun_warga_id == $rw->id);

                return [
                    'nama'      => 'RW' . $rw->nomor_rw,
                    'per_jenis' => $jenis->mapWithKeys(fn($j) => [$j => $milik->where('jenis', $j)->count()]),
                    'total'     => $milik->count(),
                ];
            }),
        ];

        $html = view('admin.rekap_pdf', [
            'detail'     => $detail,
            'periode'    => now()->locale('id')->translatedFormat('F Y'),
            'keterangan' => self::KETERANGAN,
            'dicetak'    => now()->timezone('Asia/Makassar')->locale('id')->translatedFormat('d F Y, H:i') . ' WITA',
        ])->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html);
        // kolom jenis banyak -> kertas landscape
        $pdf->setPaper('A4', $jenis->count() > 4 ? 'landscape' : 'portrait');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => ($request->boolean('unduh') ? 'attachment' : 'inline')
                . '; filename="rekap-' . now()->format('m-Y') . '.pdf"',
        ]);
    }

    //form edit profil kelurahan
    public function edit_profil_kelurahan()
    {

        $profil = ProfilKelurahan::first() ?? new ProfilKelurahan();

        return view('admin.edit_profil_kelurahan', compact('profil'));
    }

    //simpan profil kelurahan
    public function simpan_profil_kelurahan(Request $request)
    {


        $data = $request->validate([
            'nama_kelurahan' => ['required', 'string', 'max:255'],
            'kecamatan'      => ['required', 'string', 'max:255'],
            'kabupaten_kota' => ['required', 'string', 'max:255'],
            'alamat'         => ['nullable', 'string', 'max:500'],
            'kode_pos'       => ['nullable', 'digits:5'],
            'nama_lurah'     => ['nullable', 'string', 'max:255'],
            'telepon'        => ['nullable', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'email'          => ['nullable', 'email', 'max:255'],
            'visi'           => ['nullable', 'string', 'max:2000'],
            'misi'           => ['nullable', 'string', 'max:5000'],
        ], [
            'nama_kelurahan.required' => 'Nama kelurahan wajib diisi.',
            'kecamatan.required'      => 'Kecamatan wajib diisi.',
            'kabupaten_kota.required' => 'Kabupaten/Kota wajib diisi.',
            'kode_pos.digits'         => 'Kode pos harus 5 digit angka.',
            'telepon.regex'           => 'Format telepon tidak valid (hanya angka, +, -, spasi, dan tanda kurung).',
            'email.email'             => 'Format email tidak valid.',
            '*.max'                   => 'Isian terlalu panjang.',
        ]);

        // kolom kosong disimpan sebagai teks kosong, bukan NULL (aman kalau kolom di DB NOT NULL)
        $data = array_map(fn($v) => $v ?? '', $data);

        $profil = ProfilKelurahan::first() ?? new ProfilKelurahan();
        $profil->fill($data)->save();

        return redirect()->route('edit_profil_kelurahan')->with('success', 'Profil kelurahan berhasil diperbarui.');
    }

    /* ---------- Verifikasi Akun Penduduk (Semua RW) ---------- */

    public function verifikasi(Request $request)
    {
        $admin = $this->userAdmin();
        $daftarRw = RukunWarga::orderBy('nomor_rw')->get();
        $filterRw = $request->query('rw_id');

        // Ambil semua pendaftar pending (bisa difilter per RW jika dipilih)
        $queryPending = User::where('peran', 'warga')
            ->where('status_verifikasi', 'pending')
            ->whereHas('kartuKeluarga', function ($q) use ($filterRw) {
                if ($filterRw) {
                    $q->where('rukun_warga_id', $filterRw);
                }
            })
            ->with(['kartuKeluarga.kepala', 'kartuKeluarga.rw'])
            ->latest();

        $pendaftarPending = $queryPending->get();

        // Riwayat verifikasi keseluruhan (baik yang diproses Admin maupun RW)
        $riwayatVerifikasi = User::where('peran', 'warga')
            ->whereIn('status_verifikasi', ['terverifikasi', 'ditolak'])
            ->with(['kartuKeluarga.kepala', 'kartuKeluarga.rw'])
            ->whereNotNull('verified_at')
            ->latest('verified_at')
            ->take(30)
            ->get();

        $jumlahPendaftar = $pendaftarPending->count();

        return view('admin.verifikasi', compact(
            'admin',
            'daftarRw',
            'filterRw',
            'pendaftarPending',
            'riwayatVerifikasi',
            'jumlahPendaftar'
        ));
    }

    public function verifikasiAkun(User $user)
    {
        $admin = $this->userAdmin();

        // Pastikan target benar-benar akun warga
        abort_unless($user->peran === 'warga', 403, 'Target bukan akun warga.');

        // Pengaman jika RW kebetulan baru saja memproses akun ini duluan
        if (!$user->isPending()) {
            return back()->with('error', "Akun {$user->nama} sudah diproses sebelumnya.");
        }

        $user->update([
            'status_verifikasi' => 'terverifikasi',
            'verified_at'       => now(),
            'verified_by'       => $admin->id,
        ]);

        return back()->with('success', "Akun {$user->nama} berhasil diverifikasi oleh Admin.");
    }

    public function tolakAkun(Request $request, User $user)
    {
        $admin = $this->userAdmin();

        abort_unless($user->peran === 'warga', 403, 'Target bukan akun warga.');

        if (!$user->isPending()) {
            return back()->with('error', "Akun {$user->nama} sudah diproses sebelumnya.");
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|max:255',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($user, $request, $admin) {
            // 1. Hapus semua Penduduk — NIK bebas, bisa daftar ulang
            $user->kartuKeluarga?->penduduks()->delete();

            // 2. Hapus KK — No. KK bebas, bisa daftar ulang
            $user->kartuKeluarga?->delete();

            // 3. Pertahankan User — untuk riwayat & alasan penolakan
            $user->update([
                'status_verifikasi' => 'ditolak',
                'alasan_penolakan'  => $request->alasan_penolakan,
                'verified_at'       => now(),
                'verified_by'       => $admin->id,
                'rukun_warga_id'    => null,
            ]);
        });

        return back()->with('success', "Pendaftaran akun {$user->nama} ditolak oleh Admin.");
    }

    private function userAdmin()
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->peran === 'admin',
            403,
            'Halaman ini khusus Admin.'
        );

        return $user;
    }
}
