<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Mascotas')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<!-- Forzamos el color lila de fondo directamente en el atributo style del body -->

<body class="text-gray-800 font-sans flex flex-col min-h-screen" style="background-color: #f1f1f9 !important;">

    <header class="bg-slate-800 text-white shadow">
        <div class="max-w-5xl mx-auto px-6 py-5 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Sistema de Mascotas</h1>

            <nav class="space-x-4">
                <a href="{{ route('pets.index') }}" class="hover:underline">Listado</a>
                <a href="{{ route('pets.create') }}" class="hover:underline">Nueva Mascota</a>
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-8 flex-grow w-full">
        @yield('content')
    </main>

    <footer class="text-center text-sm text-gray-500 py-6 border-t border-gray-200 bg-white">
        Programación III - Laravel 13
    </footer>

</body>

</html>
