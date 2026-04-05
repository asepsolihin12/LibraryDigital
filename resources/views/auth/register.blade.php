<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - DigitalLibrary</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-orange-400 flex items-center justify-center min-h-screen">

    <div class="bg-white p-12 rounded-2xl shadow-2xl w-[500px] text-center">

        <!-- Logo + Title -->
        <div class="flex flex-col items-center mb-6">
            <img src="/images/logo.png" class="w-24 mb-2">
            <h1 class="text-2xl font-semibold text-gray-800">DigitalLibrary</h1>
            <p class="text-sm text-gray-400">Buat akun baru</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <input type="text" name="name" placeholder="Nama"
            class="w-full mb-4 px-5 py-4 rounded-xl bg-gray-100 shadow-inner">

            <input type="email" name="email" placeholder="Email"
            class="w-full mb-4 px-5 py-4 rounded-xl bg-gray-100 shadow-inner">

            <input type="password" name="password" placeholder="Password"
            class="w-full mb-4 px-5 py-4 rounded-xl bg-gray-100 shadow-inner">

            <input type="password" name="password_confirmation" placeholder="Confirm Password"
            class="w-full mb-5 px-5 py-4 rounded-xl bg-gray-100 shadow-inner">

            <select name="role" class="w-full mb-4 px-5 py-4 rounded-xl bg-gray-100 shadow-inner">
            <option value="kepalaperpustakaan">Kepalaperpustakaan</option>
            <option value="petugas">Petugas</option>
            <option value="anggota">Anggota</option>
            </select>

            <button class="w-full bg-orange-500 text-white py-4 rounded-xl shadow-md hover:bg-orange-600">
                REGISTER
            </button>
        </form>

        <p class="text-xs mt-4 text-gray-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-orange-500">Login</a>
        </p>

    </div>

</body>
</html>