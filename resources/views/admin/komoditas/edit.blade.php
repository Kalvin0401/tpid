@extends('layouts.admin')

@section('title', 'Edit Komoditas')

@section('content')

<!-- ================= HEADER ================= -->
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Komoditas
        </h1>
        <p class="text-sm text-gray-500">
            Perbarui informasi komoditas dan satuannya
        </p>
    </div>

    <div class="bg-gray-100 text-gray-600 text-xs px-3 py-1 rounded-full">
        ID: {{ $komoditas->id }}
    </div>
</div>

<!-- ================= FORM CARD ================= -->
<div class="max-w-2xl">

    <div class="bg-white rounded-2xl shadow-lg border p-8">

        <form action="{{ route('admin.komoditas.update', $komoditas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- NAMA KOMODITAS -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Komoditas
                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $komoditas->nama) }}"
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
                    value="{{ old('satuan', $komoditas->satuan) }}"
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

            <!-- ACTION BUTTON -->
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
                    Update Komoditas
                </button>

            </div>

        </form>

    </div>

</div>

@endsection