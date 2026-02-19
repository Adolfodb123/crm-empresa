<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Empleados
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <h3 class="text-2xl font-bold">Empleados</h3>

                        <!-- TODOS PUEDEN CREAR -->
                        <a href="{{ route('empleados.create') }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Nuevo Empleado
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full table-auto border-collapse border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="border px-4 py-2">ID</th>
                                    <th class="border px-4 py-2">Nombre</th>
                                    <th class="border px-4 py-2">Puesto</th>
                                    <th class="border px-4 py-2">Email</th>
                                    <th class="border px-4 py-2">Teléfono</th>
                                    <th class="border px-4 py-2">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($empleados as $empleado)
                                <tr class="hover:bg-gray-100">
                                    <td class="border px-4 py-2">{{ $empleado->id }}</td>
                                    <td class="border px-4 py-2">{{ $empleado->nombre }}</td>
                                    <td class="border px-4 py-2">{{ $empleado->puesto }}</td>
                                    <td class="border px-4 py-2">{{ $empleado->email }}</td>
                                    <td class="border px-4 py-2">{{ $empleado->telefono }}</td>

                                    <td class="border px-4 py-2">

                                        <!-- TODOS PUEDEN EDITAR -->
                                        <a href="{{ route('empleados.edit', $empleado) }}" 
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-sm">
                                            Editar
                                        </a>

                                        <!-- TODOS PUEDEN BORRAR -->
                                        <form action="{{ route('empleados.destroy', $empleado) }}" 
                                              method="POST" style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm"
                                                    onclick="return confirm('¿Eliminar empleado?')">
                                                Eliminar
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
