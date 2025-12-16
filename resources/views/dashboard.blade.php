<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Bienvenida personalizada -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold mb-2">
                            ¡Hola, {{ Auth::user()->name }}! 👋
                        </h3>
                        <p class="text-gray-600">
                            Bienvenido a tu dashboard personalizado
                        </p>
                    </div>
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" 
                             alt="Avatar" 
                             class="w-16 h-16 rounded-full border-2 border-indigo-500">
                    @endif
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
                    <h4 class="text-lg font-semibold mb-2">Cuenta Activa</h4>
                    <p class="text-3xl font-bold">✓</p>
                    <p class="text-sm mt-2 opacity-90">
                        Email verificado: {{ Auth::user()->email_verified_at ? 'Sí' : 'No' }}
                    </p>
                </div>

                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
                    <h4 class="text-lg font-semibold mb-2">Método de Login</h4>
                    <p class="text-3xl font-bold">
                        {{ Auth::user()->google_id ? '🔗' : '🔐' }}
                    </p>
                    <p class="text-sm mt-2 opacity-90">
                        {{ Auth::user()->google_id ? 'Google OAuth' : 'Usuario y Contraseña' }}
                    </p>
                </div>

                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg">
                    <h4 class="text-lg font-semibold mb-2">Miembro desde</h4>
                    <p class="text-3xl font-bold">📅</p>
                    <p class="text-sm mt-2 opacity-90">
                        {{ Auth::user()->created_at->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            <!-- Información de usuario -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-xl font-semibold mb-4">Información de tu cuenta</h4>
                    <div class="space-y-3">
                        <div class="flex border-b pb-2">
                            <span class="font-medium w-32">Nombre:</span>
                            <span class="text-gray-600">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="flex border-b pb-2">
                            <span class="font-medium w-32">Email:</span>
                            <span class="text-gray-600">{{ Auth::user()->email }}</span>
                        </div>
                        <div class="flex border-b pb-2">
                            <span class="font-medium w-32">ID Usuario:</span>
                            <span class="text-gray-600">{{ Auth::user()->id }}</span>
                        </div>
                        @if(Auth::user()->google_id)
                        <div class="flex border-b pb-2">
                            <span class="font-medium w-32">Google ID:</span>
                            <span class="text-gray-600">{{ Str::limit(Auth::user()->google_id, 20) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>