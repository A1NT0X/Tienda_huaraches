@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')
<div class="max-w-md mx-auto mt-12 mb-20 animate-fadeInUp">
    <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/50">
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">✨</div>
            <h1 class="text-3xl font-display font-bold text-gray-800">Crear cuenta</h1>
            <p class="text-gray-500 mt-2">Únete a nuestra comunidad</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre completo</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                <input id="password" type="password" name="password" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-500 text-white font-semibold py-3 rounded-xl transition-all duration-200 hover:scale-[1.02] hover:shadow-lg">
                Registrarse
            </button>

            @if (Route::has('login'))
                <div class="text-center mt-6">
                    <span class="text-gray-500">¿Ya tienes cuenta?</span>
                    <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 font-medium ml-1 hover:underline">Inicia sesión aquí</a>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection