<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel principal</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="stat-card">
                    <p class="stat-label">Equipos registrados</p>
                    <p class="stat-num">{{ $total }}</p>
                </div>
                <div class="stat-card azul">
                    <p class="stat-label">Pendientes de entrega</p>
                    <p class="stat-num">{{ $pendientes }}</p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Entregados al cliente</p>
                    <p class="stat-num">{{ $entregados }}</p>
                </div>
                <div class="stat-card azul">
                    <p class="stat-label">Eliminaciones solicitadas</p>
                    <p class="stat-num">{{ $solicitudes }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('equipos.create') }}" class="btn-primary">Registrar equipo</a>
                <a href="{{ route('equipos.index') }}" class="btn-outline">Ver todos los equipos</a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3" style="color: var(--brand-purple-dark);">Últimos equipos recibidos</h3>
                <table class="w-full text-sm text-left tabla-sistema">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Equipo</th>
                            <th>Cliente</th>
                            <th>Recibido</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recientes as $e)
                            <tr class="border-b">
                                <td>{{ $e->id }}</td>
                                <td>{{ $e->nombre_equipo }}</td>
                                <td>{{ $e->cliente->nombre }}</td>
                                <td>{{ $e->fecha_recibido->format('d/m/Y') }}</td>
                                <td>
                                    @if ($e->fecha_entregado)
                                        <span class="badge badge-ok">Entregado</span>
                                    @else
                                        <span class="badge badge-pendiente">Pendiente</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-gray-500 py-4">Aún no hay equipos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>