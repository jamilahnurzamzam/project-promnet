@extends('layouts.app')

@section('title', 'Dokumen Skripsi')
@section('role', 'Mahasiswa')

@section('sidebar')
    <a href="/mahasiswa/dashboard">Dashboard</a>
    <a href="/mahasiswa/pengajuan-judul">Pengajuan Judul</a>
    <a href="/mahasiswa/progres">Progres Skripsi</a>
    <a href="/mahasiswa/jadwal-bimbingan">Jadwal Bimbingan</a>
    <a href="/mahasiswa/dokumen">Dokumen Skripsi</a>
@endsection

@section('content')
    <h1 class="text-2xl font-bold mb-2">Dokumen Skripsi</h1>
    <p class="text-gray-500 mb-6">
        Kelola dokumen yang berkaitan dengan proses skripsi kamu.
    </p>

    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="text-lg font-bold mb-4">Unggah Dokumen</h2>

        <form>
            <div class="mb-4">
                <label class="block mb-2">Jenis Dokumen</label>
                <select class="w-full border rounded-lg p-3">
                    <option>Pilih jenis dokumen</option>
                    <option>Proposal Skripsi</option>
                    <option>Hasil Penelitian</option>
                    <option>Draft Skripsi</option>
                    <option>Dokumen Pendukung</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2">Pilih File</label>
                <input type="file" class="w-full border rounded-lg p-3">
            </div>

            <button type="button"
                class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                Unggah Dokumen
            </button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-4">Daftar Dokumen</h2>

        <p class="text-gray-500">
            Belum ada dokumen yang diunggah.
        </p>
    </div>
@endsection