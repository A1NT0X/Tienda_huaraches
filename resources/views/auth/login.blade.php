@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="max-w-md mx-auto mt-12 mb-20 animate-fadeInUp">
    <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/50">
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">🩴</div>
            <h1 class="text-3xl font-display font-bold text-gray-800">Bienvenido de vuelta</h1>
            <p class="text-gray-500 mt-2">Inicia sesión en tu cuenta</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-5">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-amber-600 focus:ring-amber-500" {{ old('remember') ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-600">Recordarme</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-amber-600 hover:text-amber-700 hover:underline">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-500 text-white font-semibold py-3 rounded-xl transition-all duration-200 hover:scale-[1.02] hover:shadow-lg">
                Iniciar sesión
            </button>

            @if (Route::has('register'))
                <div class="text-center mt-6">
                    <span class="text-gray-500">¿No tienes cuenta?</span>
                    <a href="{{ route('register') }}" class="text-amber-600 hover:text-amber-700 font-medium ml-1 hover:underline">Regístrate aquí</a>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection