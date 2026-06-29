@extends('layouts.app')

@section('title', 'Listado de Mascotas')

@section('content')

    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <form method="GET" action="{{ route('pets.index') }}" class="flex gap-3
items-center">
            <label class="font-semibold text-slate-800">Filtrar:</label>
            <input type="text" name="buscar" placeholder="Especie (Ej. Gato)" value="{{ request('buscar') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
focus:outline-none focus:ring-2 focus:ring-green-500">
            <button type="submit" class="bg-slate-800 hover:bg-slate-700
text-white px-4 py-2 rounded-lg transition">
                Buscar
            </button>
            <a href="{{ route('pets.index') }}"
                class="bg-gray-500
hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                Limpiar
            </a>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-extrabold text-[#5850ec]">
                Directorio de Mascotas
            </h2>

            <a href="{{ route('pets.create') }}"
                class="bg-[#5850ec] hover:bg-[#4f46e5] text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition-all">
                Registrar Nueva Mascota
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg
mb-4 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-[#f9fafb] text-gray-500 text-xs font-bold uppercase tracking-wider border-b border-gray-200">
                        <th class="px-6 py-4 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Nombre</th>
                        <th class="px-4 py-3 text-left">Especie</th>
                        <th class="px-4 py-3 text-left">Edad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pets as $pet)
                        
                        <tr class="border-b hover:bg-gray-100 transition">
                            <td class="px-4 py-3">{{ $pet->id }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $pet->name }}</td>
                            <td class="px-4 py-3">{{ $pet->species }}</td>
                            <td class="px-4 py-3">{{ $pet->age }} años</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">
            {{ $pets->links() }}
     </div>
    

@endsection
