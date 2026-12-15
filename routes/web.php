<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\ProfilKelurahanController;
use App\Http\Controllers\rw\RwController;


use Illuminate\Auth\Events\Login;

Route::get('/', [ProfilKelurahanController::class, 'index'])->name('publik.index');
Route::get('/profil_publik', [ProfilKelurahanController::class, 'profil'])->name('publik.profil');

// Route Registrasi & Login - Reza
Route::get('/registrasi', [RegistrasiController::class, 'regis']);
Route::post('/registrasi', [RegistrasiController::class, 'prosesRegis'])->name('prosesRegis');
Route::get('/login', [RegistrasiController::class, 'login'])->name('login');
Route::post('/login', [RegistrasiController::class, 'cekLogin'])->name('cekLogin');

//Route Penduduk - Reza
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PendudukController::class, 'beranda'])->name('beranda.penduduk');
    Route::get('/profil', [PendudukController::class, 'edit'])->name('profil.penduduk');
    Route::put('/profil', [PendudukController::class, 'update'])->name('profil.penduduk.update');
    Route::post('/logout', [RegistrasiController::class, 'logout'])->name('logout');
});

// Route tambah anggota keluarga  -- Refly
Route::get('/tambah_anggota', [PendudukController::class, 'tambahAnggotaKeluarga']);
Route::post('/tambah_anggota', [PendudukController::class, 'simpanAnggotaKeluarga'])->name('simpanAnggotaKeluarga');
Route::get('/edit_anggota/{id}', [PendudukController::class, 'editAnggotaK'])->name('editAnggotaK');
Route::post('/update_anggota/{id}', [PendudukController::class, 'updateAnggotaK'])->name('updateAnggotaK');

Route::get('/mutasi', [PendudukController::class, 'mutasi'])->name('mutasi');
Route::post('/mutasi/simpan', [PendudukController::class, 'simpanMutasi'])->name('mutasi.simpan');


//Route Admin - Muslim
//akun rw
Route::get('/user_rw', [AdminController::class, 'user_rw'])->name('user_rw');
Route::post('/tambah_rw', [AdminController::class, 'tambah_rw'])->name('tambah_rw');
Route::post('/update_rw/{id}', [AdminController::class, 'update_rw'])->name('update_rw');
Route::get('/hapus_rw/{id}', [AdminController::class, 'hapus_rw'])->name('hapus_rw');
//halaman dashboard admin
Route::get('/login/admin', [AuthController::class, 'login_admin'])->name('login_admin');
Route::post('/login/admin', [AuthController::class, 'proses_login_admin'])->name('proses_login_admin');
Route::post('/logout/admin', [AuthController::class, 'logout_admin'])->name('logout_admin');
Route::get('/dashboard/admin', [AuthController::class, 'dashboard_admin'])->name('dashboard_admin');
Route::get('/akun_warga', [AdminController::class, 'akun_warga'])->name('akun_warga');
Route::post('/akun_warga/{id}/reset', [AdminController::class, 'reset_password_warga'])->name('akun_warga_reset');
Route::get('/rekap', [AdminController::class, 'rekap'])->name('rekap');
Route::get('/rekap/pdf', [AdminController::class, 'rekap_pdf'])->name('rekap_pdf');
Route::get('/ubah_password', [AdminController::class, 'ubah_password'])->name('ubah_password');
Route::post('/ubah_password', [AdminController::class, 'simpan_password'])->name('simpan_password');
Route::get('/profil_kelurahan', [AdminController::class, 'edit_profil_kelurahan'])->name('edit_profil_kelurahan');
Route::post('/profil_kelurahan', [AdminController::class, 'simpan_profil_kelurahan'])->name('simpan_profil_kelurahan');


//halaman dashboard admin
Route::get('/login/admin', [AuthController::class, 'login_admin'])->name('login_admin');
Route::post('/login/admin', [AuthController::class, 'proses_login_admin'])->name('proses_login_admin');
Route::post('/logout/admin', [AuthController::class, 'logout_admin'])->name('logout_admin');
Route::get('/dashboard/admin', [AuthController::class, 'dashboard_admin'])->name('dashboard_admin');
Route::get('/akun_warga', [AdminController::class, 'akun_warga'])->name('akun_warga');
Route::post('/akun_warga/{id}/reset', [AdminController::class, 'reset_password_warga'])->name('akun_warga_reset');
Route::get('/rekap', [AdminController::class, 'rekap'])->name('rekap');
Route::get('/rekap/excel', [AdminController::class, 'rekap_excel'])->name('rekap_excel');
Route::get('/ubah_password', [AdminController::class, 'ubah_password'])->name('ubah_password');
Route::post('/ubah_password', [AdminController::class, 'simpan_password'])->name('simpan_password');

Route::get('/admin/verifikasi', [AdminController::class, 'verifikasi'])->name('admin.verifikasi');
Route::post('/admin/verifikasi/{user}/setujui', [AdminController::class, 'verifikasiAkun'])->name('admin.verifikasi.setujui');
Route::post('/admin/verifikasi/{user}/tolak', [AdminController::class, 'tolakAkun'])->name('admin.verifikasi.tolak');

// Route Profil Nabil
Route::middleware('auth')->group(function () {
    Route::get('/profil_kelurahan/edit', [ProfilKelurahanController::class, 'edit'])->name('edit_profil_kelurahan');
    Route::put('/profil_kelurahan', [ProfilKelurahanController::class, 'update'])->name('update_profil_kelurahan');
});

//Route R
Route::get('/login_rw', [RwController::class, 'login'])->name('rw.login');
Route::post('/login_rw', [RwController::class, 'cekLogin'])->name('rw.cekLogin');
Route::middleware('auth')->group(function () {
    Route::get('/rw/dashboard', [RwController::class, 'dashboard'])->name('rw.dashboard');
    Route::get('/rw/pengajuan', [RwController::class, 'pengajuan'])->name('rw.pengajuan');
    Route::get('/rw/verifikasi', [RwController::class, 'verifikasi'])->name('rw.verifikasi');
    Route::post('/rw/pengajuan/{id}/setujui', [RwController::class, 'setujui'])->name('rw.setujui');
    Route::post('/rw/pengajuan/{id}/tolak', [RwController::class, 'tolak'])->name('rw.tolak');
    Route::post('/rw/verifikasi/{user}', [RwController::class, 'verifikasiAkun'])->name('rw.verifikasiAkun');
    Route::post('/rw/tolak-akun/{user}', [RwController::class, 'tolakAkun'])->name('rw.tolakAkun');
    Route::post('/rw/logout', [RwController::class, 'logout'])->name('rw.logout');
});
