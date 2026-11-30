@props(['target', 'buttonMessage', 'cicloFormativo' => null])
@php
    $grados = ['basico' => 'Básico', 'medio' => 'Medio', 'superior' => 'Superior'];
@endphp
    <form action="{{ $target }}" method="POST">
        @csrf
        @isset($cicloFormativo)
            @method('PUT')
        @endisset
        <div>
            <label for="codigo_familia" class="block font-semibold">Familia profesional</label>
            <input type="text" name="codigo_familia" id="codigo_familia" value="{{ old('codigo_familia', $cicloFormativo['codigo_familia'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo_familia')])>
            @error('codigo_familia')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="grado" class="block font-semibold">Grado</label>
            <select name="grado" id="grado"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('grado')])>
                <option value="">Elige un grado</option>
                @foreach ($grados as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('grado', $cicloFormativo['grado'] ?? null) === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('grado')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="codigo" class="block font-semibold">Código</label>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $cicloFormativo['codigo'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo')])>
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="nombre" class="block font-semibold">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $cicloFormativo['nombre'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('nombre')])>
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="descripcion" class="block font-semibold">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="4"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('descripcion')])>{{ old('descripcion', $cicloFormativo['descripcion'] ?? null) }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div class="mt-4">
            <x-dopetrope.boton type="submit">
                {{ $buttonMessage }}
            </x-dopetrope.boton>
            <x-dopetrope.boton :href="route('ciclos-formativos.index')" alt>
                Volver al listado
            </x-dopetrope.boton>
        </div>
    </form>
