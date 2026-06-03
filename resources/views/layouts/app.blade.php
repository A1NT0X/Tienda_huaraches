<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tienda de Huaraches - @yield('title', 'Inicio')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fuentes: Inter + Playfair Display para títulos -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Estilos personalizados y animaciones */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        }

        h1,
        h2,
        h3,
        .font-display {
            font-family: 'Playfair Display', serif;
        }

        /* Animaciones de entrada */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes pulse-glow {
            0% {
                box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(245, 158, 11, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        /* Glass morphism */
        .glass {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Scrollbar personalizada */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #d97706;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #b45309;
        }

        /* Transición para wire:navigate */
        [wire\:navigate] {
            transition: opacity 0.2s ease;
        }

        [wire\:navigate].navigating {
            opacity: 0.5;
        }

        /* Loader personalizado */
        .loader {
            width: 40px;
            height: 40px;
            border: 4px solid #e5e7eb;
            border-top: 4px solid #d97706;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Efecto hover en tarjetas */
        .card-hover {
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.25);
        }

        /* Estilos para tarjetas con efecto glass (para formularios de autenticación) */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.1);
        }

        /* Efecto de foco en inputs */
        .input-focus {
            transition: all 0.2s ease;
        }

        .input-focus:focus {
            transform: scale(1.01);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
            border-color: #d97706;
        }

        /* Botón con degradado */
        .btn-gradient {
            background: linear-gradient(135deg, #d97706, #b45309);
            transition: all 0.2s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(217, 119, 6, 0.4);
        }
    </style>
    @livewireStyles
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 text-gray-800 antialiased" x-data="{ mobileMenuOpen: false }">

    <!-- Barra de navegación con efecto glass y animación -->
    <nav
        class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-200/50 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <!-- Logo -->
                <a href="{{ route('welcome') }}" wire:navigate class="flex items-center space-x-2 group">
                    <span class="text-2xl group-hover:scale-110 transition-transform duration-200">🩴</span>
                    <span
                        class="font-display text-xl font-bold bg-gradient-to-r from-amber-700 to-amber-500 bg-clip-text text-transparent">Fitz
                        Steps</span>
                </a>

                <!-- Desktop navigation -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('catalogo') }}" wire:navigate
                        class="px-4 py-2 text-gray-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all duration-200">Catálogo</a>
                    <a href="{{ route('carrito') }}" wire:navigate
                        class="px-4 py-2 text-gray-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all duration-200">Carrito</a>
                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.dashboard') }}" wire:navigate
                                class="px-4 py-2 text-gray-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition">Admin</a>
                        @elseif(auth()->user()->hasRole('vendedor'))
                            <a href="{{ route('vendedor.dashboard') }}" wire:navigate
                                class="px-4 py-2 text-gray-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition">Mi
                                tienda</a>
                        @else
                            <a href="{{ route('mis-pedidos') }}" wire:navigate
                                class="px-4 py-2 text-gray-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition">Mis
                                pedidos</a>
                        @endif
                    @endauth
                </div>

                <div class="hidden md:flex items-center space-x-3">
                    @guest
                        <a href="{{ route('login') }}" wire:navigate
                            class="text-gray-600 hover:text-amber-600 transition">Ingresar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" wire:navigate
                                class="bg-gradient-to-r from-amber-600 to-amber-500 text-white px-5 py-2 rounded-full text-sm font-medium hover:shadow-lg hover:scale-105 transition-all duration-200">Registrarse</a>
                        @endif
                    @else
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-2 text-gray-700 hover:text-amber-600 transition">
                                <span
                                    class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform -translate-y-2"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform translate-y-0"
                                x-transition:leave-end="opacity-0 transform -translate-y-2"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 z-50">
                                <a href="{{ route('profile') }}" wire:navigate
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-amber-50 hover:text-amber-600">Mi
                                    perfil</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Cerrar
                                        sesión</button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile menu panel with animation -->
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-4"
                class="md:hidden py-4 border-t border-gray-100">
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('catalogo') }}" wire:navigate
                        class="px-3 py-2 text-gray-600 hover:bg-amber-50 rounded-lg">Catálogo</a>
                    <a href="{{ route('carrito') }}" wire:navigate
                        class="px-3 py-2 text-gray-600 hover:bg-amber-50 rounded-lg">Carrito</a>
                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.dashboard') }}" wire:navigate
                                class="px-3 py-2 text-gray-600 hover:bg-amber-50 rounded-lg">Admin</a>
                        @elseif(auth()->user()->hasRole('vendedor'))
                            <a href="{{ route('vendedor.dashboard') }}" wire:navigate
                                class="px-3 py-2 text-gray-600 hover:bg-amber-50 rounded-lg">Mi tienda</a>
                        @else
                            <a href="{{ route('mis-pedidos') }}" wire:navigate
                                class="px-3 py-2 text-gray-600 hover:bg-amber-50 rounded-lg">Mis pedidos</a>
                        @endif
                    @endauth
                    <hr class="my-2">
                    @guest
                        <a href="{{ route('login') }}" wire:navigate
                            class="px-3 py-2 text-gray-600 hover:bg-amber-50 rounded-lg">Ingresar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" wire:navigate
                                class="px-3 py-2 text-white bg-amber-600 rounded-lg text-center">Registrarse</a>
                        @endif
                    @else
                        <a href="{{ route('profile') }}" wire:navigate
                            class="px-3 py-2 text-gray-600 hover:bg-amber-50 rounded-lg">Mi perfil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg">Cerrar
                                sesión</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Loading spinner para navegación SPA -->
    <div wire:loading wire:target="navigate" class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50">
        <div class="loader"></div>
    </div>

    <!-- Contenido principal con animación fade-in -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fadeIn">
        @yield('content')
    </main>

    <!-- Footer minimalista pero elegante -->
    <footer class="border-t border-gray-200 bg-white/50 backdrop-blur-sm mt-20 py-10 text-center text-sm text-gray-500">
        <div class="max-w-7xl mx-auto px-4">
            <p>© 2025 Tienda de Huaraches — Artesanía mexicana con ❤️</p>
            <p class="mt-2 text-xs">Hecho con Laravel, Livewire y Tailwind CSS</p>
        </div>
    </footer>

    @livewireScripts
    <!-- Script para manejar evento de navegación y quitar loader manual si es necesario -->
    <script>
        document.addEventListener('livewire:navigated', () => {
            // Pequeña animación en el contenido
            document.querySelector('main').classList.add('animate-fadeIn');
            setTimeout(() => {
                document.querySelector('main').classList.remove('animate-fadeIn');
            }, 600);
        });
    </script>
</body>

</html>