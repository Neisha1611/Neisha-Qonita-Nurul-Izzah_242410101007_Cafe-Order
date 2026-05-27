<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F8F5F1] min-h-screen flex items-center justify-center p-6">

<div class="grid lg:grid-cols-2 bg-white rounded-3xl overflow-hidden shadow-2xl max-w-5xl w-full">

    <div class="hidden lg:flex relative">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085"
             class="w-full h-full object-cover">

        <div class="absolute inset-0 bg-black/40"></div>

        <div class="absolute bottom-10 left-10 text-white">
            <h1 class="text-5xl font-black">NgopiAja</h1>
            <p class="mt-4 text-lg">Admin dashboard cafe management</p>
        </div>
    </div>

    <div class="p-10 lg:p-16">

        <h2 class="text-4xl font-black text-gray-800">
            Welcome Back 👋
        </h2>

        <p class="mt-3 text-gray-500">
            Login sebagai admin cafe
        </p>

        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-4 rounded-xl mt-6">
                {{ session('error') }}
            </div>
        @endif

        <form action="/login" method="POST" class="mt-10">
            @csrf

            <div class="mb-6">
                <label class="font-semibold text-gray-700">Email</label>

                <input type="email"
                       name="email"
                       placeholder="Masukkan email"
                       class="w-full mt-2 p-4 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div class="mb-6">
                <label class="font-semibold text-gray-700">Password</label>

                <input type="password"
                       name="password"
                       placeholder="Masukkan password"
                       class="w-full mt-2 p-4 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <button class="w-full bg-orange-500 hover:bg-orange-600 transition text-white p-4 rounded-2xl text-lg font-bold">
                LOGIN
            </button>
        </form>
    </div>

</div>

</body>
</html>