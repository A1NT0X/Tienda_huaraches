@extends('layouts.app')

@section('title', 'Verificar correo')

@section('content')
<div class="max-w-md mx-auto mt-12 mb-20 animate-fadeInUp">
    <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/50 text-center">
        <div class="text-5xl mb-4">📧</div>
        <h1 class="text-2xl md:text-3xl font-display font-bold text-gray-800 mb-2">Verifica tu correo electrónico</h1>
        <p class="text-gray-500 mb-6">Antes de continuar, revisa tu bandeja de entrada.</p>

        @if (session('resent'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm animate-fadeInUp">
                ✅ Se ha enviado un nuevo enlace de verificación a tu correo.
            </div>
        @endif

        <p class="text-gray-600 mb-4">
            Por favor, revisa el correo que te enviamos para confirmar tu cuenta.<br>
            Si no lo recibiste, haz clic en el botón para solicitar otro.
        </p>

        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-500 text-white font-semibold py-3 rounded-xl transition-all duration-200 hover:scale-[1.02] hover:shadow-lg">
                🔄 Reenviar correo de verificación
            </button>
        </form>

        <div class="mt-6 text-sm text-gray-400">
            ¿Necesitas ayuda? <a href="{{ route('login') }}" class="text-amber-600 hover:underline">Volver al inicio de sesión</a>
        </div>
    </div>
</div>
@endsection