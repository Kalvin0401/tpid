<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>TPID</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

   <div class="min-h-screen flex items-center justify-center bg-gray-100">

    <!-- CARD UTAMA (TIDAK TERPENGARUH FORM) -->
    <div class="w-full max-w-3xl min-h-[650px]
                bg-white rounded-2xl shadow-xl
                flex items-center justify-center">

        <!-- WRAPPER FORM (UKURAN TERKONTROL) -->
        <div class="w-full max-w-sm px-6">
            {{ $slot }}
        </div>

    </div>

</div>



</body>
</html>
