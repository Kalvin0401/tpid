@extends('layouts.admin')

@section('content')

<!-- ================= HEADER ================= -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Data Pasar Kabupaten Kerinci
    </h1>
    <p class="text-sm text-gray-500">
        Manajemen data pasar di Kabupaten Kerinci
    </p>
</div>

<!-- ================= ACTION BAR ================= -->
<div class="flex justify-between items-center mb-4">
    <div></div>

    <a href="{{ route('admin.kecamatan.create') }}"
       class="inline-flex items-center gap-2
              bg-blue-600 hover:bg-blue-700
              text-white text-sm font-medium
              px-4 py-2 rounded-lg shadow transition">
        <!-- ICON PLUS -->
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 4v16m8-8H4"/>
        </svg>
        Tambah 
    </a>
</div>

<!-- ================= TABLE CARD ================= -->
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">

    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3 text-left w-20">No</th>
                <th class="px-4 py-3 text-left">Nama Pasar</th>
                <th class="px-4 py-3 text-center w-32">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @foreach($pasar as $item)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">
                    {{ ($pasar->currentPage()-1)*$pasar->perPage() + $loop->iteration }}
                </td>

                <td class="px-4 py-3 font-medium text-gray-800">
                    {{ $item->nama }}
                </td>

                <td class="px-4 py-3 text-center">
                    <a href="{{ route('admin.kecamatan.edit',$item->id) }}"
                       class="inline-flex items-center gap-1
                              text-blue-600 hover:text-blue-800
                              text-sm font-medium">
                        <!-- ICON EDIT -->
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M11 5h2M12 7v10m9-5a9 9 0 11-18 0
                                     9 9 0 0118 0z"/>
                        </svg>
                        Edit
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- ================= PAGINATION ================= -->
<div class="mt-4">
    {{ $pasar->links() }}
</div>

@endsection
