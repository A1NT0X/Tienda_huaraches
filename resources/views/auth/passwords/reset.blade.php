@extends('layouts.app')

@section('title', 'Restablecer contraseña')

@section('content')
    <div class="max-w-md mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="glass-card rounded-2xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <div class="text-5xl mb-3">🔐</div>
                <h1 class="text-3xl font-display font-bold text-gray-800">Nueva contraseña</h1>
                <p class="text-gray-500 mt-2">Ingresa tu nueva contraseña para acceder a tu cuenta</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required
                        autocomplete="email" autofocus
                        class="input-focus w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:border-amber-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="input-focus w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:border-amber-500 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password-confirm" class="block text-sm font-medium text-gray-700 mb-1">Confirmar nueva
                        contraseña</label>
                    <input id="password-confirm" type="password" name="password_confirmation" required
                        autocomplete="new-password"
                        class="input-focus w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:border-amber-500">
                </div>

                <button type="submit"
                    class="btn-gradient w-full text-white font-semibold py-3 rounded-xl transition-all duration-200">
                    Restablecer contraseña
                </button>

                <div class="text-center mt-6">
                    <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 text-sm">← Volver al inicio de
                        sesión</a>
                </div>
            </form>
        </div>
    </div>
@endsection