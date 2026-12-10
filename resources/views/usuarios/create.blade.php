<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo usuario</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('usuarios.store') }}"
                  class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf

                @if ($errors->any())
                    <div class="p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <input name="name" value="{{ old('name') }}" placeholder="Nombre completo *"
                       class="w-full border-gray-300 rounded-md" required>
                <input name="username" value="{{ old('username') }}" placeholder="Nombre de usuario *"
                       class="w-full border-gray-300 rounded-md" required>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Correo *"
                       class="w-full border-gray-300 rounded-md" required>
                <input type="password" name="password" placeholder="Contraseña (mínimo 8 caracteres) *"
                       class="w-full border-gray-300 rounded-md" required>
                <input type="password" name="password_confirmation" placeholder="Confirmar contraseña *"
                       class="w-full border-gray-300 rounded-md" required>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_admin" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                    Es administrador
                </label>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('usuarios.index') }}" class="btn-outline">Cancelar</a>
                    <button class="btn-primary">Crear usuario</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>