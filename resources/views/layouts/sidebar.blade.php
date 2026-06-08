<aside class="w-64 bg-blue-800 text-white">
    <div class="p-4 text-xl font-bold">
        Admin Panel
    </div>

    <nav class="mt-4 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">
            Dashboard
        </a>

        <a href="{{ route('kecamatan.index') }}" class="block px-4 py-2 hover:bg-blue-700">
            Data Kecamatan
        </a>

        <a href="{{ route('komoditas.index') }}" class="block px-4 py-2 hover:bg-blue-700">
            Data Komoditas
        </a>

        <a href="{{ route('admin.harga.pdf.form') }}"class="block px-4 py-2 hover:bg-blue-700">
        📄 Download Harga PDF
        </a>



        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-4 py-2 hover:bg-red-600">
                Logout
            </button>
        </form>
    </nav>
</aside>
