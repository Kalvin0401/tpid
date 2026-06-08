@extends('layouts.admin')

@section('title', 'Tambah Pasar')

@section('content')

<!-- ================= HEADER ================= -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Tambah Pasar
    </h1>
    <p class="text-sm text-gray-500">
        Tambahkan data pasar baru Kabupaten Kerinci
    </p>
</div>

<!-- ================= FORM CARD ================= -->
<div class="max-w-xl">

    <div class="bg-white rounded-2xl shadow-lg border p-8">

        <form action="{{ route('admin.pasar.store') }}" method="POST">
            @csrf

            <!-- INPUT NAMA PASAR -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Pasar
                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Contoh: Pasar Sungai Penuh"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           focus:border-blue-500 transition
                           @error('nama') border-red-500 @enderror"
                    required
                >

                @error('nama')
                    <p class="text-red-500 text-xs mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="flex justify-between items-center">

                <a href="{{ route('admin.pasar.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition">
                    ← Kembali
                </a>

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700
                           text-white font-medium
                           px-6 py-3 rounded-xl shadow-md
                           transition hover:scale-105">
                    Simpan Pasar
                </button>

            </div>

        </form>

    </div>

</div>

@endsection