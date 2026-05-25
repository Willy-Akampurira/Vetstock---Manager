<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ mobileMenuOpen: false }" x-cloak>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'VETSTOCK – MANAGER') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>[x-cloak]{display:none!important}</style>
    </head>
    <body class="font-sans antialiased bg-gray-100">
        
        <div class="flex h-screen overflow-hidden bg-gray-100">
            
            <aside class="hidden md:flex md:flex-shrink-0 w-72 bg-gray-900 text-white flex-col border-r border-gray-800">
                <div class="flex flex-col h-full overflow-y-auto">
                    <x-sidebar />
                </div>
            </aside>

            <div x-show="mobileMenuOpen" class="fixed inset-0 z-50 md:hidden" role="dialog" aria-modal="true">
                <div @click="mobileMenuOpen = false" class="fixed inset-0 bg-opacity-75 transition-opacity"></div>
                
                <div class="fixed inset-y-0 left-0 flex flex-col w-72 bg-gray-900 text-white shadow-xl transform transition ease-in-out duration-300"
                     x-show="mobileMenuOpen"
                     x-transition:enter="transition ease-in-out duration-300"
                     x-transition:enter-start="-translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full">
                    
                    <div class="flex items-center justify-between p-4 border-b border-gray-700">
                        <span class="font-bold">Menu</span>
                        <button @click="mobileMenuOpen = false" class="text-white"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <x-sidebar />
                    </div>
                </div>
            </div>

            <div class="flex flex-col flex-1 w-0 overflow-hidden">
                
                @include('layouts.navigation')

                <main class="flex-1 relative overflow-y-auto focus:outline-none">
                    <div class="py-6">
                        <div class="w-full mx-auto px-4 sm:px-6 md:px-8 overflow-hidden">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
        
        <footer class="px-4 sm:px-6 py-4 text-center text-xs text-gray-400">
                        © {{ date('Y') }} VETSTOCK – MANAGER. Developed by
                        <span class="font-semibold">willstech99</span>.
        </footer>

        @stack('scripts')
    </body>
</html>