@extends('layouts.app')

@section('title', 'Recuperar contraseña')

@section('content')
    <div class="max-w-md mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="glass-card rounded-2xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <div class="text-5xl mb-3">📧</div>
                <h1 class="text-3xl font-display font-bold text-gray-800">Recuperar acceso</h1>
                <p class="text-gray-500 mt-2">Te enviaremos un enlace para restablecer tu contraseña</p>
            </div>

            @if (session('status'))
                <div
                    class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm animate-fadeInUp">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="input-focus w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/50 focus:outline-none focus:border-amber-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 animate-fadeInUp">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="btn-gradient w-full text-white font-semibold py-3 rounded-xl transition-all duration-200">
                    Enviar enlace de restablecimiento
                </button>

                <div class="text-center mt-6">
                    <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 text-sm">← Volver al inicio de
                        sesión</a>
                </div>
            </form>
        </div>
    </div>
@endsection