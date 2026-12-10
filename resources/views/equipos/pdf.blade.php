<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de equipos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .encabezado { text-align: center; margin-bottom: 14px; }
        .encabezado img { max-height: 70px; margin-bottom: 6px; }
        h1 { font-size: 16px; margin: 0 0 4px 0; }
        .filtros { font-size: 10px; color: #555; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #e5e7eb; text-align: left; padding: 6px; border: 1px solid #bbb; }
        td { padding: 5px 6px; border: 1px solid #ccc; }
        .pie { margin-top: 12px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="encabezado">
        <img src="{{ public_path('images/logo.png') }}" alt="Logotipo">
        <h1>Reporte de equipos en mantenimiento</h1>
        <div class="filtros">
            Generado el {{ now()->format('d/m/Y H:i') }}
            @if ($desde) · Desde: {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} @endif
            @if ($marca) · Marca: {{ $marca }} @endif
            @if ($tipoFiltro) · Mantenimiento: {{ $tipoFiltro->nombre }} @endif
            @if (! $desde && ! $marca && ! $tipoFiltro) · Sin filtros @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Fecha de recibido</th>
                <th>Fecha de entrega</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->id }}</td>
                    <td>{{ $equipo->nombre_equipo }}</td>
                    <td>{{ $equipo->tipo_equipo }}</td>
                    <td>{{ $equipo->fecha_recibido->format('d/m/Y') }}</td>
                    <td>{{ $equipo->fecha_entregado?->format('d/m/Y') ?? 'Pendiente' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">No hay equipos con esos filtros.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pie">Total de equipos: {{ $equipos->count() }}</div>
</body>
</html>