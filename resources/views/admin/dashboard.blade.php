
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('role', 'Halaman Admin Prodi')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/admin/dashboard"
            class="block bg-slate-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="/admin/data-mahasiswa"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Data Mahasiswa
        </a>

        <a href="/admin/data-dosen"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Data Dosen
        </a>

        <a href="/admin/data-prodi"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Data Program Studi
        </a>

        <a href="/admin/pengajuan-judul"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Pengajuan Judul
        </a>

        <a href="/admin/penentuan-pembimbing"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Penentuan Pembimbing
        </a>

        <a href="/admin/penugasan-validator"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Penugasan Validator
        </a>

        <a href="/admin/monitoring-bimbingan"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Monitoring Bimbingan
        </a>

        <a href="/admin/monitoring-validasi"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Monitoring Validasi
        </a>

        <a href="/admin/laporan"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Laporan
        </a>
    </nav>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-slate-800">
        Dashboard Admin Prodi
    </h1>

    <p class="text-slate-500 mt-2">
        Kelola data akademik, bimbingan, dan validasi penelitian.
    </p>

    <div class="grid md:grid-cols-3 gap-5 mt-8">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Data Mahasiswa</h3>
            <p class="text-sm text-slate-500 mt-2">
                Kelola data mahasiswa program studi.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Data Dosen</h3>
            <p class="text-sm text-slate-500 mt-2">
                Kelola informasi dosen.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Data Program Studi</h3>
            <p class="text-sm text-slate-500 mt-2">
                Kelola informasi program studi.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Pengajuan Judul</h3>
            <p class="text-sm text-slate-500 mt-2">
                Pantau pengajuan judul skripsi.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Penentuan Pembimbing</h3>
            <p class="text-sm text-slate-500 mt-2">
                Tentukan dosen pembimbing mahasiswa.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Penugasan Validator</h3>
            <p class="text-sm text-slate-500 mt-2">
                Tentukan dosen validator penelitian.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Monitoring Bimbingan</h3>
            <p class="text-sm text-slate-500 mt-2">
                Pantau aktivitas bimbingan mahasiswa.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Monitoring Validasi</h3>
            <p class="text-sm text-slate-500 mt-2">
                Pantau proses validasi penelitian.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Laporan</h3>
            <p class="text-sm text-slate-500 mt-2">
                Lihat laporan dan rekapitulasi sistem.
            </p>
        </div>

    </div>
@endsection
