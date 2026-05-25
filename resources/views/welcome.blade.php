<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VETSTOCK – MANAGER</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo.webp') }}" type="image/webp">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900"
      style="background-image: url('{{ asset('images/vetstock.jpg') }}'); 
             background-size: cover; 
             background-position: center;">

    <!-- Overlay -->
    <div class="min-h-screen bg-gray-900 bg-opacity-60 flex flex-col items-center justify-center">

        <!-- Logo -->
        <div class="mb-6">
            <img src="{{ asset('images/logo.webp') }}" alt="VETSTOCK Logo" class="w-32 h-32">
        </div>

        <!-- Headline -->
        <h1 class="text-3xl font-bold text-white mb-2 text-center">VETSTOCK – MANAGER</h1>
        <p class="text-lg text-gray-200 mb-8 text-center">Veterinary Drugshop Management System</p>

        <!-- Buttons -->
        <div class="flex space-x-4">
            <a href="{{ route('login') }}" 
               class="px-6 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                Log In
            </a>
            @role ('Super Admin')
            <a href="{{ route('register') }}" 
               class="px-6 py-2 bg-white text-green-600 rounded-lg shadow hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-green-500">
                Register
            </a>
            @endrole
        </div>

        <!-- Footer -->
        <footer class="absolute bottom-4 text-xs text-gray-300 text-center">
            © {{ date('Y') }} VETSTOCK – MANAGER. Developed by <span class="font-semibold">willstech99</span>.
        </footer>
    </div>
</body>
</html>
