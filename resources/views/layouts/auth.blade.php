<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autenticación') - Tienda de Huaraches</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: white; /* Fondo blanco */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(0);
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.08);
        }
        .input-focus {
            transition: all 0.2s ease;
        }
        .input-focus:focus {
            transform: scale(1.01);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
            border-color: #d97706;
        }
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
<body>
    <div class="w-full max-w-md animate-fadeInUp">
        @yield('content')
    </div>
    @livewireScripts
</body>
</html>