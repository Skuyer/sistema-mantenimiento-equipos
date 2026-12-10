<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Equipos</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('ok'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex flex-wrap gap-3 mb-4">
                    <input type="text" name="nombre" value="{{ request('nombre') }}"
                           placeholder="Nombre del equipo" class="border-gray-300 rounded-md">
                    <input type="text" name="marca" value="{{ request('marca') }}"
                           placeholder="Marca" class="border-gray-300 rounded-md">
                    <input type="date" name="fecha_recibido" value="{{ request('fecha_recibido') }}"
                           class="border-gray-300 rounded-md">
                    <button class="btn-primary">Buscar</button>
                    <a href="{{ route('equipos.index') }}" class="btn-outline">Limpiar</a>
                    <a href="{{ route('equipos.create') }}"
                       class="ml-auto btn-primary">Registrar equipo</a>
                </form>
                <form method="GET" action="{{ route('equipos.pdf') }}"
                  class="flex flex-wrap items-end gap-3 mb-6 p-4 bg-gray-50 rounded-md">
                <div>
                    <label class="block text-xs text-gray-600">Desde (fecha de recibido)</label>
                    <input type="date" name="desde" class="border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-xs text-gray-600">Marca</label>
                    <input type="text" name="marca" placeholder="Todas" class="border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-xs text-gray-600">Tipo de mantenimiento</label>
                    <select name="tipo_mantenimiento_id" class="border-gray-300 rounded-md">
                        <option value="">Todos</option>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn-danger">Exportar PDF</button>
                </form>

                <table class="w-full text-sm text-left tabla-sistema">
                    <thead class="border-b font-semibold">
                        <tr>
                            <th class="py-2">ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Marca</th>
                            <th>Mantenimiento</th>
                            <th>Cliente</th>
                            <th>Recibido</th>
                            <th>Entregado</th>
                            <th>Imágenes</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($equipos as $equipo)
                            <tr class="border-b">
                                <td class="py-2">{{ $equipo->id }}</td>
                                <td>{{ $equipo->nombre_equipo }}</td>
                                <td>{{ $equipo->tipo_equipo }}</td>
                                <td>{{ $equipo->marca }}</td>
                                <td>{{ $equipo->mantenimientos->pluck('nombre')->join(', ') }}</td>
                                <td>{{ $equipo->cliente->nombre }}</td>
                                <td>{{ $equipo->fecha_recibido->format('d/m/Y') }}</td>
                                <td>
                                    @if ($equipo->fecha_entregado)
                                        <span class="badge badge-ok">{{ $equipo->fecha_entregado->format('d/m/Y') }}</span>
                                    @else
                                        <span class="badge badge-pendiente">Pendiente</span>
                                    @endif
                                </td>
                                <td>
                                    @foreach ($equipo->imagenes as $img)
                                        <a href="{{ asset('storage/'.$img->ruta) }}" target="_blank">
                                            <img src="{{ asset('storage/'.$img->ruta) }}" alt="Imagen"
                                                 style="width: 40px; height: 40px; object-fit: cover; display: inline-block;"
                                                 class="rounded border">
                                        </a>
                                    @endforeach
                                </td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <a href="{{ route('equipos.edit', $equipo) }}" class="link-brand">Editar</a>

                                        @if (! $equipo->eliminacion_solicitada)
                                            <form method="POST" action="{{ route('equipos.solicitar', $equipo) }}"
                                                  onsubmit="return confirm('¿Solicitar la eliminación de este equipo?')">
                                                @csrf
                                                @method('PATCH')
                                                <button class="text-orange-600 hover:underline">Solicitar eliminación</button>
                                            </form>
                                        @else
                                            <span class="px-2 py-1 text-xs bg-orange-100 text-orange-800 rounded">Eliminación solicitada</span>

                                            @if (auth()->user()->is_admin)
                                                <form method="POST" action="{{ route('equipos.destroy', $equipo) }}"
                                                      onsubmit="return confirm('¿Eliminar definitivamente este equipo del listado?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-red-600 hover:underline">Eliminar</button>
                                                </form>

                                                <form method="POST" action="{{ route('equipos.cancelar', $equipo) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="text-gray-600 hover:underline">Cancelar solicitud</button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="py-4 text-center text-gray-500">No hay equipos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $equipos->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>