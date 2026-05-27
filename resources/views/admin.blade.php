<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Admin</title>

    @vite(['resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F5F5F5] min-h-screen">

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-72 bg-white min-h-screen shadow-xl p-8">

        <h1 class="text-4xl font-black text-orange-500">
            NgopiAja
        </h1>

        <p class="text-gray-400 mt-2">
            Admin Dashboard
        </p>

        <div class="mt-12 space-y-4">

            <div class="bg-orange-500 text-white p-4 rounded-2xl font-bold">
                Dashboard
            </div>

            <a href="/cafe"
               class="block bg-gray-100 hover:bg-gray-200 transition p-4 rounded-2xl font-semibold">
                Pemesanan
            </a>

            <a href="/logout"
               class="block bg-red-500 hover:bg-red-600 transition text-white p-4 rounded-2xl font-bold text-center">
                Logout
            </a>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="flex-1 p-10">

        <div class="flex justify-between items-center">

            <div>
                <h2 class="text-5xl font-black text-gray-800">
                    Dashboard Admin
                </h2>

            </div>

            <div class="bg-white px-6 py-4 rounded-2xl shadow-md">
                <p class="text-gray-400 text-sm">
                    Total Menu
                </p>

                <h2 id="totalMenu" class="text-3xl font-black text-orange-500">
                    {{ count($menus) }}
                </h2>
            </div>

        </div>

        <!-- FORM -->
        <div class="bg-white rounded-3xl shadow-xl p-8 mt-10">

            <h3 class="text-3xl font-black mb-8">
                Tambah Menu Baru
            </h3>

            <div class="grid md:grid-cols-2 gap-6">

                <input type="text"
                       id="menuName"
                       placeholder="Nama menu"
                       class="p-4 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-400">

                <input type="number"
                       id="menuPrice"
                       placeholder="Harga"
                       class="p-4 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-400">

            </div>

            <button id="addMenuBtn"
                    class="bg-orange-500 hover:bg-orange-600 transition text-white px-8 py-4 rounded-2xl font-bold mt-8">
                Tambah Menu
            </button>

        </div>

        <!-- MENU LIST -->
        <div id="menuList"
             class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">

            @foreach($menus as $menu)

                <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

                    <img src="{{ $menu['image'] }}"
                         class="h-52 w-full object-cover">

                    <div class="p-6">

                        <h2 class="text-2xl font-black text-gray-800">
                            {{ $menu['name'] }}
                        </h2>

                        <p class="mt-3 text-orange-500 font-bold text-xl">
                            Rp {{ number_format($menu['price']) }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

<script type="module" src="{{ Vite::asset('resources/js/admin.js') }}"></script>

</body>
</html>