<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Clientes
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <h3 class="text-2xl font-bold">Clientes</h3>

                        @can('crear clientes')
                            <a href="{{ route('clientes.create') }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                Nuevo Cliente
                            </a>
                        @endcan
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table id="tabla-clientes" class="w-full table-auto border-collapse border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="border px-4 py-2">ID</th>
                                    <th class="border px-4 py-2">Foto</th>
                                    <th class="border px-4 py-2">Nombre</th>
                                    <th class="border px-4 py-2">Email</th>
                                    <th class="border px-4 py-2">Teléfono</th>
                                    <th class="border px-4 py-2">Dirección</th>
                                    <th class="border px-4 py-2">PDF</th>
                                    <th class="border px-4 py-2">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clientes as $cliente)
                                <tr class="hover:bg-gray-100">
                                    <td class="border px-4 py-2">{{ $cliente->id }}</td>
                                    <td class="border px-4 py-2">
                                        @if($cliente->foto)
                                            <img src="{{ asset('storage/' . $cliente->foto) }}" width="60" class="rounded">
                                        @else
                                            <span class="text-gray-500">Sin foto</span>
                                        @endif
                                    </td>
                                    <td class="border px-4 py-2">{{ $cliente->nombre }}</td>
                                    <td class="border px-4 py-2">{{ $cliente->email }}</td>
                                    <td class="border px-4 py-2">{{ $cliente->telefono }}</td>
                                    <td class="border px-4 py-2">{{ $cliente->direccion }}</td>
                                    <td class="border px-4 py-2">
                                        @if($cliente->documento)
                                            <a href="{{ asset('storage/' . $cliente->documento) }}" 
                                               target="_blank" 
                                               class="bg-gray-600 hover:bg-gray-700 text-white px-2 py-1 rounded text-sm">
                                                Ver PDF
                                            </a>
                                        @else
                                            <span class="text-gray-500">Sin PDF</span>
                                        @endif
                                    </td>

                                    <td class="border px-4 py-2">

                                        @can('editar clientes')
                                            <a href="{{ route('clientes.edit', $cliente) }}" 
                                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-sm">
                                                Editar
                                            </a>
                                        @endcan

                                        @can('borrar clientes')
                                            <form action="{{ route('clientes.destroy', $cliente) }}" 
                                                  method="POST" style="display:inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm"
                                                        onclick="return confirm('¿Eliminar cliente?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endcan

                                        @cannot('editar clientes')
                                            @cannot('borrar clientes')
                                                <span class="text-gray-500">Solo lectura</span>
                                            @endcannot
                                        @endcannot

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

    <!-- Inicialización de DataTables -->
    <script>
        $(document).ready(function() {
            $('#tabla-clientes').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                }
            });
        });
    </script>

</x-app-layout>






