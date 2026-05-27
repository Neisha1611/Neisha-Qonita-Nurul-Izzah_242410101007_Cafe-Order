<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>NgopiAja</title>

    @vite(['resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>

<body class="bg-orange-50 min-h-screen">

<!-- NAVBAR -->
<div class="bg-white border-b shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <div>
            <h1 class="text-3xl font-bold text-orange-500">
                NgopiAja ☕
            </h1>

            <p class="text-gray-500 text-sm">
                Pesan kopi favoritmu
            </p>
        </div>

        <a href="/admin"
           class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl transition">
            Kembali
        </a>

    </div>
</div>

<!-- CONTENT -->
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="grid lg:grid-cols-3 gap-8">

        <!-- MENU -->
        <div class="lg:col-span-2">

            <h2 class="text-3xl font-bold mb-6">
                Menu Cafe
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                @foreach($menus as $menu)

                <div class="bg-white rounded-2xl overflow-hidden shadow-md">

                    <img
                        src="{{ $menu['image'] }}"
                        class="h-52 w-full object-cover"
                    >

                    <div class="p-5">

                        <h3 class="text-2xl font-bold">
                            {{ $menu['name'] }}
                        </h3>

                        <p class="text-orange-500 font-semibold mt-2">
                            Rp {{ number_format($menu['price'],0,',','.') }}
                        </p>

                        <button
                            class="addBtn mt-5 w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-xl font-semibold transition"
                            data-name="{{ $menu['name'] }}"
                            data-price="{{ $menu['price'] }}"
                        >
                            Tambah ke Cart
                        </button>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

        <!-- CART -->
        <div>

            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-5">

                <h2 class="text-3xl font-bold mb-6">
                    Cart 🛒
                </h2>

                <div id="cartList" class="space-y-4">

                    <p class="text-gray-400">
                        Belum ada pesanan
                    </p>

                </div>

                <div class="border-t mt-6 pt-6">

                    <div class="flex justify-between items-center mb-5">

                        <h3 class="text-xl font-bold">
                            Total
                        </h3>

                        <p id="totalText"
                           class="text-2xl font-bold text-orange-500">
                            Rp 0
                        </p>

                    </div>

                    <button
                        id="checkoutBtn"
                        class="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-semibold transition"
                    >
                        Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module" src="{{ Vite::asset('resources/js/cafe.js') }}"></script>

</body>
</html>