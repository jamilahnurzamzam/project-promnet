@extends('layouts.app')

@section('title', 'Pengajuan Judul')
@section('role', 'Pengajuan Judul Skripsi')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/mahasiswa/dashboard"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="/mahasiswa/pengajuan-judul"
            class="block bg-blue-700 p-3 rounded-lg">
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
        Pengajuan Judul Skripsi
    </h1>

    <p class="text-slate-500 mt-2">
        Silakan isi informasi judul skripsi yang ingin diajukan.
    </p>

    <div class="bg-white rounded-xl shadow-sm p-6 mt-8 max-w-3xl">

        <form>
            <div class="mb-5">
                <label class="block font-medium mb-2">
                    Judul Skripsi
                </label>
                <input type="text"
                    placeholder="Masukkan judul skripsi"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">
                    Topik Penelitian
                </label>
                <input type="text"
                    placeholder="Masukkan topik penelitian"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">
                    Deskripsi Penelitian
                </label>
                <textarea rows="5"
                    placeholder="Jelaskan gambaran penelitianmu"
                    class="w-full border rounded-lg p-3"></textarea>
            </div>

            <button type="button"
                class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-lg">
                Kirim Pengajuan
            </button>
        </form>

    </div>
@endsection
