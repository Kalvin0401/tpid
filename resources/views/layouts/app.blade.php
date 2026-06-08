<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TPID Harga')</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

{{-- NAVBAR --}}
<nav class="bg-white border-b-2 border-indigo-600 shadow-sm">
    <div class="container mx-auto px-4 h-16 flex justify-between items-center">

        <!-- KIRI: LOGO + JUDUL -->
        <div class="flex items-center gap-3">
            <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEiAVAA6CUfvzqFzxTEFlotKvg_Tcv1_9oqFoipK9WmzsVQ4DiqasXTAlSa1B-Rn79jL96OgUYZm2PXs22B3s6iW-BmL-8OLVAjHH0MGswOYwSBUHgJ90qfMWZ2iDBSqdO1Zs3XFv-CkGproFAGH5J-gAOzQkSwQM46QXJ8npW6u6MSj_EY3jyzuCA/w247-h320/Kabupaten%20Kerinci%20[KoleksiLogo.com].png"
                 class="h-10"
                 alt="Logo Kabupaten Kerinci">

            <span class="font-semibold text-gray-800">
                TPID Kabupaten Kerinci
            </span>
        </div>

        <!-- KANAN: USER -->
        @auth
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">
                Hi, {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-indigo-700 hover:underline font-medium">
                    Logout
                </button>
            </form>
        </div>
        @endauth

    </div>
</nav>


{{-- BODY --}}
<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    @auth
        @if(auth()->user()->role === 'admin')
            @include('layouts.sidebar-admin')
        @elseif(auth()->user()->role === 'user')
            @include('layouts.sidebar-user')
        @endif
    @endauth

    {{-- CONTENT --}}
    <main class="flex-1 p-6 bg-slate-100">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-3">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</div>

</body>
</html>
