@extends('layouts.admin')

@section('title', 'Edit Kecamatan')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Pasar</h1>

<form action="{{ route('admin.kecamatan.update', $pasar->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input
        type="text"
        name="nama"
        value="{{ $pasar->nama }}"
        class="border p-2 w-full mb-3"
        required
    >

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Update
    </button>
</form>
@endsection
