@extends('layouts.admin')

@section('content')

<div class="max-w-md bg-white p-6 rounded-xl shadow">

    <h2 class="text-lg font-semibold mb-4">
        Download Rekap Harga Bulanan
    </h2>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-3 py-2 rounded mb-3 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.harga.export.download') }}" method="POST">
        @csrf

        <label class="block text-sm font-medium mb-2">
            Pilih Bulan
        </label>

        <input type="month"
               name="bulan"
               required
               class="w-full border rounded px-3 py-2 mb-4">

        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded">
            Download Excel
        </button>
    </form>

</div>

@endsection