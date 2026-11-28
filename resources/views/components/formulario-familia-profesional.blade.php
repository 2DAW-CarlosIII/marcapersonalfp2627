@props(['target', 'buttonMessage', 'familiaProfesional' => null])
    <form action="{{ $target }}" method="POST">
        @csrf
        @isset($familiaProfesional)
            @method('PUT')
        @endisset
        <div>
            <label for="codigo" class="block font-semibold">Código</label>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $familiaProfesional['codigo'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo')])>
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="nombre" class="block font-semibold">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $familiaProfesional['nombre'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('nombre')])>
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="descripcion" class="block font-semibold">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="4"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('descripcion')])>{{ old('descripcion', $familiaProfesional['descripcion'] ?? null) }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div class="mt-4">
            <x-dopetrope.boton type="submit">
                {{ $buttonMessage }}
            </x-dopetrope.boton>
            <x-dopetrope.boton :href="route('familias-profesionales.index')" alt>
                Volver al listado
            </x-dopetrope.boton>
        </div>
    </form>
