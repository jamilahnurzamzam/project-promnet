@extends('layouts.app')

@section('title', 'Jadwal Bimbingan')
@section('role', 'Mahasiswa')

@section('sidebar')
    <a href="/mahasiswa/dashboard">Dashboard</a>
    <a href="/mahasiswa/pengajuan-judul">Pengajuan Judul</a>
    <a href="/mahasiswa/progres">Progres Skripsi</a>
    <a href="/mahasiswa/jadwal-bimbingan">Jadwal Bimbingan</a>
@endsection

@section('content')
    <h1 class="text-2xl font-bold mb-2">Jadwal Bimbingan</h1>
    <p class="text-gray-500 mb-6">
        Ajukan jadwal konsultasi dengan dosen pembimbing.
    </p>

    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="text-lg font-bold mb-4">Ajukan Jadwal</h2>

        <form>
            <div class="mb-4">
                <label class="block mb-2">Tanggal Bimbingan</label>
                <input type="date" class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Waktu Bimbingan</label>
                <input type="time" class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Topik Bimbingan</label>
                <textarea rows="3"
                    class="w-full border rounded-lg p-3"
                    placeholder="Tuliskan hal yang ingin dikonsultasikan..."></textarea>
            </div>

            <button type="button"
                class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                Ajukan Jadwal
            </button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-4">Riwayat Pengajuan Jadwal</h2>
        <p class="text-gray-500">
            Belum ada jadwal bimbingan yang diajukan.
        </p>
    </div>
@endsection