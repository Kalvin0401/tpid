@extends('layouts.admin')

@section('title', 'Tambah Komoditas')

@section('content')

<!-- ================= HEADER ================= -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Tambah Komoditas
    </h1>
    <p class="text-sm text-gray-500">
        Tambahkan komoditas baru beserta satuannya
    </p>
</div>

<!-- ================= FORM CARD ================= -->
<div class="max-w-2xl">

    <div class="bg-white rounded-2xl shadow-lg border p-8">

        <form action="{{ route('admin.komoditas.store') }}" method="POST">
            @csrf

            <!-- NAMA KOMODITAS -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Komoditas
                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Contoh: Beras Premium"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300
                           focus:outline-none focus:ring-2 focus:ring-indigo-500
                           focus:border-indigo-500 transition
                           @error('nama') border-red-500 @enderror"
                    required
                >

                @error('nama')
                    <p class="text-red-500 text-xs mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- SATUAN -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Satuan
                </label>

                <input
                    type="text"
                    name="satuan"
                    value="{{ old('satuan') }}"
                    placeholder="Contoh: kg, liter, pack"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300
                           focus:outline-none focus:ring-2 focus:ring-indigo-500
                           focus:border-indigo-500 transition
                           @error('satuan') border-red-500 @enderror"
                >

                @error('satuan')
                    <p class="text-red-500 text-xs mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="flex justify-between items-center">

                <a href="{{ route('admin.komoditas.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition">
                    ← Kembali
                </a>

                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700
                           text-white font-medium
                           px-6 py-3 rounded-xl shadow-md
                           transition hover:scale-105">
                    Simpan Komoditas
                </button>

            </div>

        </form>

    </div>

</div>

@endsection