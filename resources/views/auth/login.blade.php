<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - DigitalLibrary</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#8ED1DC] flex items-center justify-center min-h-screen">

    <div class="bg-white p-10 rounded-2xl shadow-2xl w-[400px] text-center">
        
        <!-- Logo -->
        <div class="flex flex-col items-center mb-6">
    <img src="/images/logo.png" alt="Logo" class="w-20 mb-2">
    <h1 class="text-xl font-semibold text-gray-800">DigitalLibrary</h1>
    <p class="text-sm text-gray-400">Silahkan login untuk melanjutkan</p>
    </div>

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input type="email" name="email" placeholder="Email"
                class="w-full mb-4 px-4 py-3 rounded-xl bg-gray-100 shadow-inner focus:outline-none">

            <input type="password" name="password" placeholder="Password"
class="w-full mb-4 px-4 py-3 rounded-xl bg-gray-100 shadow-inner focus:outline-none">

            <button class="w-full bg-blue-500 text-white py-3 rounded-xl shadow-md hover:bg-blue-600">
             LOGIN
            </button>
        </form>

        <!-- Register -->
        <p class="text-xs mt-4 text-gray-400">
         Don’t have an account?
        <a href="{{ route('register') }}" class="text-blue-500">Register here</a>
        </p>

    </div>

</body>
</html>