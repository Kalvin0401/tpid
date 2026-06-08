@extends('layouts.admin')

@section('title', 'Edit Pasar')

@section('content')

<!-- ================= HEADER ================= -->
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Pasar
        </h1>
        <p class="text-sm text-gray-500">
            Perbarui data pasar Kabupaten Kerinci
        </p>
    </div>

    <div class="bg-gray-100 text-gray-600 text-xs px-3 py-1 rounded-full">
        ID: {{ $pasar->id }}
    </div>
</div>

<!-- ================= FORM CARD ================= -->
<div class="max-w-xl">

    <div class="bg-white rounded-2xl shadow-lg border p-8">

        <form action="{{ route('admin.pasar.update', $pasar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- INPUT NAMA -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Pasar
                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $pasar->nama) }}"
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

            <!-- ACTION BUTTONS -->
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
                    Update Pasar
                </button>

            </div>

        </form>

    </div>

</div>

@endsection