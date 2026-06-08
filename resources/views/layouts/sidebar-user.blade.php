<aside class="w-64 bg-slate-900 text-gray-200 min-h-screen">

    <!-- HEADER SIDEBAR -->
    <div class="h-16 flex items-center px-6 border-b border-slate-800">
        <span class="text-lg font-semibold tracking-wide text-white">
            TPID USER
        </span>
    </div>

    <!-- MENU -->
    <nav class="mt-4 space-y-2 px-3">

        <!-- DASHBOARD -->
        <a href="{{ route('user.dashboard') }}"
           class="group flex items-center gap-3 px-4 py-3 rounded-lg relative transition-all duration-200
           {{ request()->routeIs('user.dashboard') 
                ? 'bg-indigo-700 text-white shadow-md' 
                : 'hover:bg-slate-800 hover:text-white' }}">

            <!-- ACTIVE INDICATOR -->
            @if(request()->routeIs('user.dashboard'))
                <span class="absolute left-0 top-0 h-full w-1 bg-indigo-400 rounded-r"></span>
            @endif

            <!-- ICON -->
            <svg class="w-5 h-5 transition-transform duration-200 group-hover:scale-110"
                 fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m5-5h2" />
            </svg>

            <span class="text-sm font-medium">Dashboard</span>
        </a>

        <!-- INPUT HARGA -->
        <a href="{{ route('user.harga.create') }}"
           class="group flex items-center gap-3 px-4 py-3 rounded-lg relative transition-all duration-200
           {{ request()->routeIs('user.harga.create') 
                ? 'bg-indigo-700 text-white shadow-md' 
                : 'hover:bg-slate-800 hover:text-white' }}">

            @if(request()->routeIs('user.harga.create'))
                <span class="absolute left-0 top-0 h-full w-1 bg-indigo-400 rounded-r"></span>
            @endif

            <svg class="w-5 h-5 transition-transform duration-200 group-hover:scale-110"
                 fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 4v16m8-8H4" />
            </svg>

            <span class="text-sm font-medium">Input Harga Komoditas</span>
        </a>

        <!-- DATA HARGA -->
        <a href="{{ route('user.harga.index') }}"
           class="group flex items-center gap-3 px-4 py-3 rounded-lg relative transition-all duration-200
           {{ request()->routeIs('user.harga.index') 
                ? 'bg-indigo-700 text-white shadow-md' 
                : 'hover:bg-slate-800 hover:text-white' }}">

            @if(request()->routeIs('user.harga.index'))
                <span class="absolute left-0 top-0 h-full w-1 bg-indigo-400 rounded-r"></span>
            @endif

            <svg class="w-5 h-5 transition-transform duration-200 group-hover:scale-110"
                 fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 10h18M3 14h18M5 6h14M5 18h14" />
            </svg>

            <span class="text-sm font-medium">Data Harga Komoditas</span>
        </a>

    </nav>

</aside>