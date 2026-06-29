<!DOCTYPE html>
<html lang="es">

<head>
   <meta charset="UTF-8">
    <title>@yield('title', 'Sistema de Mascotas')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<!-- Forzamos el color lila de fondo directamente en el atributo style del body -->

<body class="bg-[#f3f4f6] text-gray-800 font-sans"> <!-- Fondo gris claro para toda la página -->">

    <header class="bg-white border-b border-gray-200 shadow-sm"> <!-- Cambiado a fondo blanco con borde sutil -->">
        <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-black text-[#5850ec]">Sistema de Mascotas</h1> <!-- Título en púrpura e intenso -->

            <nav class="space-x-4">
                <a href="{{ route('pets.index') }}" class="hover:underline">Listado</a>
                <a href="{{ route('pets.create') }}" class="hover:underline">Nueva Mascota</a>
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-8">
        @yield('content')
    </main>

    <footer class="text-center text-sm text-gray-500 py-6">
        Programación III - Laravel 13
    </footer>

</body>

</html>
