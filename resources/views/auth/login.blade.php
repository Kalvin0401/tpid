<x-guest-layout>

<a href="{{ route('home') }}" 
   style="position: fixed; top: 24px; left: 24px; z-index: 9999;"
   class="flex items-center gap-2 text-gray-600 hover:text-indigo-700 bg-white hover:bg-gray-50 px-4 py-2 rounded-full shadow-md transition-all text-sm font-medium border border-gray-200">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    Kembali
</a>

<div class="w-full flex justify-center mt-10 sm:mt-0">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg px-8 py-10">

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm text-center font-medium">
                Email belum terdaftar atau password salah.
            </div>
        @endif

        <div class="flex justify-center mb-4">
            <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEiAVAA6CUfvzqFzxTEFlotKvg_Tcv1_9oqFoipK9WmzsVQ4DiqasXTAlSa1B-Rn79jL96OgUYZm2PXs22B3s6iW-BmL-8OLVAjHH0MGswOYwSBUHgJ90qfMWZ2iDBSqdO1Zs3XFv-CkGproFAGH5J-gAOzQkSwQM46QXJ8npW6u6MSj_EY3jyzuCA/w247-h320/Kabupaten%20Kerinci%20[KoleksiLogo.com].png"
                 class="h-20"
                 alt="Logo Kabupaten">
        </div>

        <div class="text-center mb-8">
            <h1 class="text-lg font-semibold text-gray-800">
                Tim Pengendali Inflasi Daerah
            </h1>
            <p class="text-sm text-gray-500">
                Kabupaten Kerinci
            </p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">
                    Email atau Username
                </label>
                <input type="text" name="email" required
                       class="w-full h-11 px-4 border border-gray-300 rounded-lg
                              focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <div class="flex justify-between mb-1">
                    <label class="text-sm font-medium">Password</label>
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-indigo-600 hover:underline">
                        Forgot Password?
                    </a>
                </div>

                <input type="password" name="password" required
                       class="w-full h-11 px-4 border border-gray-300 rounded-lg
                              focus:ring-2 focus:ring-indigo-500">
            </div>

            <button type="submit"
                    class="w-full h-11 bg-indigo-700 hover:bg-indigo-800
                           text-white rounded-lg font-medium transition-colors">
                Masuk
            </button>
        </form>

    </div>
</div>

</x-guest-layout>