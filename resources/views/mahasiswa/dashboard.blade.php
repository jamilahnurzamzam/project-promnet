
@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('role', 'Halaman Mahasiswa')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/mahasiswa/dashboard" class="block bg-blue-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Pengajuan Judul
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Dosen Pembimbing
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Progres Skripsi
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Dokumen Skripsi
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Jadwal Bimbingan
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Validasi Penelitian
        </a>
    </nav>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-slate-800">
        Dashboard Mahasiswa
    </h1>

    <p class="text-slate-500 mt-2">
        Selamat datang! Pantau proses penyelesaian skripsimu di sini.
    </p>

    <div class="grid md:grid-cols-3 gap-5 mt-8">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Pengajuan Judul</h3>
            <p class="text-sm text-slate-500 mt-2">
                Ajukan judul skripsimu.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Progres Skripsi</h3>
            <p class="text-sm text-slate-500 mt-2">
                Pantau tahapan pengerjaan.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold">Validasi Penelitian</h3>
            <p class="text-sm text-slate-500 mt-2">
                Pantau pengajuan validasi.
            </p>
        </div>

    </div>
@endsection
