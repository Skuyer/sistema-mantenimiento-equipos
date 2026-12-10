<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar equipo #{{ $equipo->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('equipos.update', $equipo) }}" enctype="multipart/form-data"
                  class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <h3 class="font-semibold">Datos del cliente</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input name="cliente_nombre" value="{{ old('cliente_nombre', $equipo->cliente->nombre) }}" placeholder="Nombre *" class="border-gray-300 rounded-md" required>
                    <input name="cliente_telefono" value="{{ old('cliente_telefono', $equipo->cliente->telefono) }}" placeholder="Teléfono *" class="border-gray-300 rounded-md" required>
                    <input name="cliente_direccion" value="{{ old('cliente_direccion', $equipo->cliente->direccion) }}" placeholder="Dirección (opcional)" class="border-gray-300 rounded-md">
                </div>

                <h3 class="font-semibold">Datos del equipo</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input name="nombre_equipo" value="{{ old('nombre_equipo', $equipo->nombre_equipo) }}" class="border-gray-300 rounded-md" required>
                    <input name="tipo_equipo" value="{{ old('tipo_equipo', $equipo->tipo_equipo) }}" class="border-gray-300 rounded-md" required>
                    <input name="marca" value="{{ old('marca', $equipo->marca) }}" class="border-gray-300 rounded-md" required>
                </div>
                <textarea name="accesorios_entregados" rows="2" placeholder="Accesorios entregados"
                          class="w-full border-gray-300 rounded-md">{{ old('accesorios_entregados', $equipo->accesorios_entregados) }}</textarea>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label>Fecha de recibido *
                        <input type="date" name="fecha_recibido"
                               value="{{ old('fecha_recibido', $equipo->fecha_recibido->toDateString()) }}"
                               class="block w-full border-gray-300 rounded-md" required>
                    </label>
                    <label>Fecha de entrega
                        <input type="date" name="fecha_entregado"
                               value="{{ old('fecha_entregado', $equipo->fecha_entregado?->toDateString()) }}"
                               class="block w-full border-gray-300 rounded-md">
                    </label>
                </div>

                <h3 class="font-semibold">Mantenimiento</h3>
                @foreach ($tipos as $tipo)
                    @php $actual = $actuales->get($tipo->id); @endphp
                    <div class="border rounded-md p-3">
                        <label class="flex items-center gap-2 font-medium">
                            <input type="checkbox" name="mantenimientos[{{ $tipo->id }}][tipo_id]" value="{{ $tipo->id }}"
                                   {{ old("mantenimientos.$tipo->id.tipo_id", $actual ? $tipo->id : null) ? 'checked' : '' }}>
                            {{ $tipo->nombre }}
                        </label>
                        <textarea name="mantenimientos[{{ $tipo->id }}][descripcion]" rows="2"
                                  placeholder="Especifica qué se va a hacer"
                                  class="mt-2 w-full border-gray-300 rounded-md">{{ old("mantenimientos.$tipo->id.descripcion", $actual?->pivot->descripcion) }}</textarea>
                    </div>
                @endforeach

                <h3 class="font-semibold">Imágenes (máximo 3 en total)</h3>
                @if ($equipo->imagenes->isNotEmpty())
                    <div class="flex flex-wrap gap-4">
                        @foreach ($equipo->imagenes as $img)
                            <div class="text-center text-sm">
                                <img src="{{ asset('storage/'.$img->ruta) }}" alt="Imagen del equipo"
                                     style="width: 140px; height: 110px; object-fit: cover;" class="rounded border">
                                <label class="flex items-center justify-center gap-1 mt-1">
                                    <input type="checkbox" name="quitar_imagenes[]" value="{{ $img->id }}"> Quitar
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="imagenes[]" accept="image/*" multiple>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('equipos.index') }}" class="btn-outline">Cancelar</a>
                    <button class="btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>