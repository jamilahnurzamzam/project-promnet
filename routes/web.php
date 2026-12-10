<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', function () {
    //return view('sis');
//});

Route::get('/', function () {
    return view('guest.dashboard');
});

Route::get('/mahasiswa/dashboard', function () {
    return view('mahasiswa.dashboard');
});

Route::get('/dosen/dashboard', function () {
    return view('dosen.dashboard');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/mahasiswa/pengajuan-judul', function () {
    return view('mahasiswa.pengajuan-judul');
});

Route::get('/mahasiswa/progres', function () {
    return view('mahasiswa.progres');
});

Route::get('/mahasiswa/jadwal-bimbingan', function () {
    return view('mahasiswa.jadwal-bimbingan');
});

Route::get('/mahasiswa/dokumen', function () {
    return view('mahasiswa.dokumen');
});

Route::get('/mahasiswa/validasi', function () {
    return view('mahasiswa.validasi');
});

Route::get('/dosen/mahasiswa-bimbingan', function () {
    return view('dosen.mahasiswa-bimbingan');
});

Route::get('/dosen/jadwal-bimbingan', function () {
    return view('dosen.jadwal-bimbingan');
});

Route::get('/dosen/catatan-bimbingan', function () {
    return view('dosen.catatan-bimbingan');
});

Route::get('/dosen/dokumen-mahasiswa', function () {
    return view('dosen.dokumen-mahasiswa');
});

Route::get('/dosen/validasi-penelitian', function () {
    return view('dosen.validasi-penelitian');
});

Route::get('/dosen/laporan-bimbingan', function () {
    return view('dosen.laporan-bimbingan');
});

Route::get('/admin/data-mahasiswa', function () {
    return view('admin.data-mahasiswa');
});

Route::get('/admin/data-dosen', function () {
    return view('admin.data-dosen');
});

Route::get('/admin/data-prodi', function () {
    return view('admin.data-prodi');
});

Route::get('/admin/pengajuan-judul', function () {
    return view('admin.pengajuan-judul');
});

Route::get('/admin/penentuan-pembimbing', function () {
    return view('admin.penentuan-pembimbing');
});

Route::get('/admin/penugasan-validator', function () {
    return view('admin.penugasan-validator');
});

Route::get('/admin/monitoring-bimbingan', function () {
    return view('admin.monitoring-bimbingan');
});

Route::get('/admin/monitoring-validasi', function () {
    return view('admin.monitoring-validasi');
});

Route::get('/admin/laporan', function () {
    return view('admin.laporan');
});