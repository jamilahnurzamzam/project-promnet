
@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('role', 'Halaman Dosen')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/dosen/dashboard"
           class="block bg-emerald-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="/dosen/mahasiswa-bimbingan"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Mahasiswa Bimbingan
        </a>

        <a href="/dosen/jadwal-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">
            Jadwal Bimbingan
        </a>

        <a href="/dosen/catatan-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">
            Catatan Bimbingan
        </a>

        <a href="/dosen/dokumen-mahasiswa" class="block hover:bg-slate-700 p-3 rounded-lg">
            Dokumen Mahasiswa
        </a>

        <a href="/dosen/validasi-penelitian" class="block hover:bg-slate-700 p-3 rounded-lg">
            Validasi Penelitian
        </a>

        <a href="/dosen/laporan-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">
            Laporan Bimbingan
        </a>
    </nav>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-slate-800">
        Dashboard Dosen
    </h1>

    <p class="text-slate-500 mt-2">
        Selamat datang! Kelola aktivitas bimbingan dan validasi penelitian.
    </p>

    <div class="grid md:grid-cols-3 gap-5 mt-8">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Mahasiswa Bimbingan</h3>
            <p class="text-sm text-slate-500 mt-2">
                Lihat daftar mahasiswa yang menjadi tanggung jawabmu.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Jadwal Bimbingan</h3>
            <p class="text-sm text-slate-500 mt-2">
                Atur jadwal dan ketersediaan bimbingan.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Catatan Bimbingan</h3>
            <p class="text-sm text-slate-500 mt-2">
                Berikan arahan dan catatan revisi mahasiswa.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Dokumen Mahasiswa</h3>
            <p class="text-sm text-slate-500 mt-2">
                Periksa dokumen skripsi mahasiswa.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Validasi Penelitian</h3>
            <p class="text-sm text-slate-500 mt-2">
                Lakukan validasi sesuai penugasan.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Laporan Bimbingan</h3>
            <p class="text-sm text-slate-500 mt-2">
                Lihat rekap aktivitas bimbingan.
            </p>
        </div>

    </div>
@endsection
