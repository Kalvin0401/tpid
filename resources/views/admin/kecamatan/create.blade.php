@extends('layouts.admin')

@section('title', 'Tambah Kecamatan')

@section('content')
    <h1 class="text-xl font-bold mb-4">Tambah Pasar</h1>

    <form action="{{ route('admin.kecamatan.store') }}" method="POST">
        @csrf
        <input
            type="text"
            name="nama"
            class="border p-2 w-full mb-3"
            placeholder="Nama Pasar"
            required
        >

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
@endsection
