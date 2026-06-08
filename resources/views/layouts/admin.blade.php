<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Inflasi Kerinci</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 bg-gradient-to-b from-emerald-800 to-green-700 text-white shadow-lg">

        <!-- HEADER -->
        <div class="p-6 border-b border-green-600">
            <h2 class="text-lg font-bold tracking-wide">
                ADMIN PANEL
            </h2>
            <p class="text-xs text-green-100 mt-1">
                TPID Kabupaten Kerinci
            </p>
        </div>

        <!-- MENU -->
        <nav class="p-4 space-y-2 text-sm">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-2 rounded-lg transition
                      {{ request()->routeIs('admin.dashboard')
                         ? 'bg-white text-emerald-700 font-semibold shadow'
                         : 'hover:bg-green-600/70' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.pasar.index') }}"
               class="block px-4 py-2 rounded-lg transition
                      {{ request()->routeIs('admin.pasar.*')
                         ? 'bg-white text-emerald-700 font-semibold shadow'
                         : 'hover:bg-green-600/70' }}">
                Data Pasar
            </a>

            <a href="{{ route('admin.komoditas.index') }}"
               class="block px-4 py-2 rounded-lg transition
                      {{ request()->routeIs('admin.komoditas.*')
                         ? 'bg-white text-emerald-700 font-semibold shadow'
                         : 'hover:bg-green-600/70' }}">
                Data Komoditas
            </a>

            <a href="{{ route('admin.harga.index') }}"
               class="block px-4 py-2 rounded-lg transition
                      {{ request()->routeIs('admin.harga.*')
                         ? 'bg-white text-emerald-700 font-semibold shadow'
                         : 'hover:bg-green-600/70' }}">
                Data Harga
            </a>

        </nav>

    </aside>


    <!-- ================= MAIN ================= -->
    <div class="flex-1 flex flex-col">

        <!-- ================= NAVBAR ================= -->
        <header class="bg-white shadow-sm border-b px-6 py-4 flex justify-between items-center">

            <h1 class="text-lg font-semibold text-gray-700">
                Dashboard Admin
            </h1>

            <div class="flex items-center gap-4 text-sm">

                <span class="text-gray-600">
                    Hi, <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="text-red-600 hover:text-red-700 font-medium">
                        Logout
                    </button>
                </form>

            </div>

        </header>


        <!-- ================= CONTENT ================= -->
        <main class="flex-1 p-6 overflow-auto">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>