<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Usuarios</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('ok'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-end mb-4">
                    <a href="{{ route('usuarios.create') }}"
                       class="btn-primary">Nuevo usuario</a>
                </div>

                <table class="w-full text-sm text-left">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">Nombre</th>
                            <th>Usuario</th>
                            <th>Correo</th>
                            <th>Rol</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $u)
                            <tr class="border-b">
                                <td class="py-2">{{ $u->name }}</td>
                                <td>{{ $u->username }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->is_admin ? 'Administrador' : 'Usuario' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>