<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editar Usuario</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-md mx-auto">
            <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
                @csrf
                @method('PATCH')

                <label class="block mb-2">Rol:</label>
                <select name="role" class="w-full border rounded p-2">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ $usuario->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>

                <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
            </form>
        </div>
    </div>
</x-app-layout>
