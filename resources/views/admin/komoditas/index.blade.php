@extends('layouts.admin')

@section('content')

<!-- ================= HEADER ================= -->
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Data Komoditas
        </h1>
        <p class="text-sm text-gray-500">
            Manajemen daftar komoditas dan satuan harga
        </p>
    </div>

    <div class="bg-indigo-100 text-indigo-700 text-sm px-4 py-2 rounded-full font-semibold">
        Total: {{ $komoditas->total() }} Komoditas
    </div>
</div>

<!-- ================= ACTION BAR ================= -->
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.komoditas.create') }}"
       class="inline-flex items-center gap-2
              bg-indigo-600 hover:bg-indigo-700
              text-white text-sm font-medium
              px-5 py-2.5 rounded-xl shadow-md
              transition hover:scale-105">
        ➕ Tambah Komoditas
    </a>
</div>

<!-- ================= FLASH MESSAGE ================= -->
@if(session('success'))
<div class="mb-4 bg-green-50 border border-green-200
            text-green-700 px-4 py-3 rounded-xl text-sm shadow-sm">
    {{ session('success') }}
</div>
@endif

<!-- ================= TABLE CARD ================= -->
<div class="bg-white rounded-2xl shadow-lg border overflow-hidden">

    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
            <tr>
                <th class="px-6 py-4 text-left w-20">No</th>
                <th class="px-6 py-4 text-left">Nama Komoditas</th>
                <th class="px-6 py-4 text-left w-32">Satuan</th>
                <th class="px-6 py-4 text-center w-44">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">

            @forelse ($komoditas as $item)
            <tr class="hover:bg-gray-50 transition duration-200">

                <td class="px-6 py-4 text-gray-500">
                    {{ ($komoditas->currentPage()-1)*$komoditas->perPage() + $loop->iteration }}
                </td>

                <td class="px-6 py-4 font-semibold text-gray-800">
                    {{ $item->nama }}
                </td>

                <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-medium rounded-full
                                 bg-gray-100 text-gray-700">
                        {{ $item->satuan ?? '-' }}
                    </span>
                </td>

                <td class="px-6 py-4 text-center">

                    <div class="flex justify-center gap-3">

                        <!-- EDIT -->
                        <a href="{{ route('admin.komoditas.edit', $item->id) }}"
                           class="px-3 py-1.5 text-xs rounded-lg
                                  bg-blue-100 text-blue-700
                                  hover:bg-blue-600 hover:text-white
                                  transition">
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form action="{{ route('admin.komoditas.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus komoditas ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="px-3 py-1.5 text-xs rounded-lg
                                           bg-red-100 text-red-600
                                           hover:bg-red-600 hover:text-white
                                           transition">
                                Hapus
                            </button>
                        </form>

                    </div>

                </td>

            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-8 text-gray-400">
                    Belum ada data komoditas
                </td>
            </tr>
            @endforelse

        </tbody>
    </table>
</div>

<!-- ================= PAGINATION ================= -->
<div class="mt-6">
    {{ $komoditas->links() }}
</div>

@endsection