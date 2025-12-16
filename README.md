# Sistema de Autenticación Laravel

Proyecto desarrollado con Laravel que implementa un sistema completo de autenticación con múltiples métodos de inicio de sesión.

## 🚀 Características

- ✅ Autenticación tradicional (usuario y contraseña)
- ✅ Login con Google mediante OAuth
- ✅ Dashboard personalizado para usuarios autenticados
- ✅ Página de bienvenida para visitantes
- ✅ Interfaz moderna y responsive con Tailwind CSS

## 📋 Requisitos

- PHP 8.1 o superior
- Composer
- Node.js y NPM
- MySQL/PostgreSQL
- Cuenta de Google Cloud (para OAuth)

## 🔧 Instalación

1. Clonar el repositorio:
```bash
git clone [tu-repositorio]
cd [nombre-proyecto]
```

2. Instalar dependencias:
```bash
composer install
npm install
```

3. Configurar el archivo `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configurar la base de datos en `.env`

5. Configurar credenciales de Google OAuth:
```env
GOOGLE_CLIENT_ID=tu-client-id
GOOGLE_CLIENT_SECRET=tu-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

6. Ejecutar migraciones:
```bash
php artisan migrate
```

7. Compilar assets:
```bash
npm run dev
```

8. Iniciar el servidor:
```bash
php artisan serve
```

## 🎯 Uso

- Visita `http://localhost:8000` para ver la página de bienvenida
- Regístrate con email/contraseña o usa tu cuenta de Google
- Accede al dashboard personalizado después de autenticarte

## 🛠️ Tecnologías Utilizadas

- Laravel 10.x
- Laravel Breeze (Autenticación)
- Laravel Socialite (OAuth Google)
- Tailwind CSS
- Blade Templates

## 📝 Estructura del Proyecto

- `app/Http/Controllers/GoogleAuthController.php` - Controlador para autenticación con Google
- `resources/views/welcome.blade.php` - Página de bienvenida
- `resources/views/dashboard.blade.php` - Dashboard personalizado
- `routes/web.php` - Definición de rutas

## 👤 Autor

[Tu Nombre]

## 📄 Licencia

Este proyecto es de código abierto bajo la licencia MIT.