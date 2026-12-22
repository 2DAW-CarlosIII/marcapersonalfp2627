@props(['target', 'buttonMessage', 'moduloFormativo' => null])
@php
    $cursos = ['PRIMERO', 'SEGUNDO'];
    // En el alta, el centro se propone desde la configuración (5.2); en la edición, el del módulo.
    $centro = $moduloFormativo['centro'] ?? config('marcapersonalfp.centro');
@endphp
    <form action="{{ $target }}" method="POST">
        @csrf
        @isset($moduloFormativo)
            @method('PUT')
        @endisset
        <div>
            <label for="codigo_ciclo" class="block font-semibold">Ciclo formativo</label>
            <input type="text" name="codigo_ciclo" id="codigo_ciclo" value="{{ old('codigo_ciclo', $moduloFormativo?->ciclo?->codigo ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo_ciclo')])>
            @error('codigo_ciclo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="nombre" class="block font-semibold">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $moduloFormativo['nombre'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('nombre')])>
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="codigo" class="block font-semibold">Código</label>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $moduloFormativo['codigo'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo')])>
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="horas_totales" class="block font-semibold">Horas totales</label>
            <input type="number" name="horas_totales" id="horas_totales" value="{{ old('horas_totales', $moduloFormativo['horas_totales'] ?? null) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('horas_totales')])>
            @error('horas_totales')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="curso_escolar" class="block font-semibold">Curso</label>
            <select name="curso_escolar" id="curso_escolar"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('curso_escolar')])>
                <option value=""></option>
                @foreach ($cursos as $curso)
                    <option value="{{ $curso }}" @selected(old('curso_escolar', $moduloFormativo['curso_escolar'] ?? null) === $curso)>{{ $curso }}</option>
                @endforeach
            </select>
            @error('curso_escolar')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="centro" class="block font-semibold">Centro</label>
            <input type="text" name="centro" id="centro" value="{{ old('centro', $centro) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('centro')])>
            @error('centro')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="descripcion" class="block font-semibold">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="4"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('descripcion')])>{{ old('descripcion', $moduloFormativo['descripcion'] ?? null) }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div class="mt-4">
            <x-dopetrope.boton type="submit">
                {{ $buttonMessage }}
            </x-dopetrope.boton>
            <x-dopetrope.boton :href="route('modulos-formativos.index')" alt>
                Volver al listado
            </x-dopetrope.boton>
        </div>
    </form>
