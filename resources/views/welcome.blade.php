<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenido - Mi Aplicación</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="relative min-h-screen flex flex-col items-center justify-center">
        <!-- Header -->
        <div class="absolute top-0 right-0 p-6">
            @auth
                <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 hover:text-gray-900">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-gray-900 mr-4">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="text-sm text-gray-700 hover:text-gray-900">Registrarse</a>
            @endauth
        </div>

        <!-- Contenido Principal -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">
                Bienvenido a <span class="text-indigo-600">Mi Aplicación</span>
            </h1>
            
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Una plataforma moderna con autenticación segura y múltiples opciones de inicio de sesión.
            </p>

            <div class="flex gap-4 justify-center mb-12">
                @guest
                    <a href="{{ route('register') }}" 
                       class="px-8 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold">
                        Comenzar Ahora
                    </a>
                    <a href="{{ route('login') }}" 
                       class="px-8 py-3 bg-white text-indigo-600 border-2 border-indigo-600 rounded-lg hover:bg-indigo-50 transition font-semibold">
                        Iniciar Sesión
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" 
                       class="px-8 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold">
                        Ir al Dashboard
                    </a>
                @endguest
            </div>

            <!-- Características -->
            <div class="grid md:grid-cols-3 gap-8 mt-16">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-indigo-600 text-4xl mb-4">🔐</div>
                    <h3 class="text-xl font-semibold mb-2">Autenticación Segura</h3>
                    <p class="text-gray-600">Sistema de login tradicional con validación robusta</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-indigo-600 text-4xl mb-4">🚀</div>
                    <h3 class="text-xl font-semibold mb-2">Login con Google</h3>
                    <p class="text-gray-600">Acceso rápido mediante tu cuenta de Google</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-indigo-600 text-4xl mb-4">⚡</div>
                    <h3 class="text-xl font-semibold mb-2">Dashboard Personalizado</h3>
                    <p class="text-gray-600">Interfaz intuitiva adaptada a tus necesidades</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>