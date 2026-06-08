@extends('layouts.admin')

@section('content')

<!-- ================= HEADER ================= -->
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Data Pasar Kabupaten Kerinci
        </h1>
        <p class="text-sm text-gray-500">
            Manajemen data pasar di Kabupaten Kerinci
        </p>
    </div>

    <div class="bg-blue-100 text-blue-700 text-sm px-4 py-2 rounded-full font-semibold">
        Total: {{ $pasar->total() }} Pasar
    </div>
</div>

<!-- ================= ACTION BAR ================= -->
<div class="flex justify-between items-center mb-4">

    <div></div>

    <a href="{{ route('admin.pasar.create') }}"
       class="inline-flex items-center gap-2
              bg-blue-600 hover:bg-blue-700
              text-white text-sm font-medium
              px-5 py-2.5 rounded-xl shadow-md transition hover:scale-105">
        ➕ Tambah Pasar
    </a>

</div>

<!-- ================= TABLE CARD ================= -->
<div class="bg-white rounded-2xl shadow-lg border overflow-hidden">

    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
            <tr>
                <th class="px-6 py-4 text-left w-20">No</th>
                <th class="px-6 py-4 text-left">Nama Pasar</th>
                <th class="px-6 py-4 text-center w-40">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">

            @forelse($pasar as $item)
            <tr class="hover:bg-gray-50 transition duration-200">

                <td class="px-6 py-4 text-gray-500">
                    {{ ($pasar->currentPage()-1)*$pasar->perPage() + $loop->iteration }}
                </td>

                <td class="px-6 py-4 font-semibold text-gray-800">
                    {{ $item->nama }}
                </td>

                <td class="px-6 py-4 text-center">

                    <div class="flex justify-center gap-3">

                        <!-- EDIT -->
                        <a href="{{ route('admin.pasar.edit',$item->id) }}"
                           class="px-3 py-1.5 text-xs rounded-lg
                                  bg-blue-100 text-blue-700
                                  hover:bg-blue-600 hover:text-white
                                  transition">
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form action="{{ route('admin.pasar.destroy',$item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus pasar ini?')">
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
                <td colspan="3" class="px-6 py-6 text-center text-gray-400">
                    Data pasar belum tersedia
                </td>
            </tr>
            @endforelse

        </tbody>
    </table>
</div>

<!-- ================= PAGINATION ================= -->
<div class="mt-6">
    {{ $pasar->links() }}
</div>

@endsection