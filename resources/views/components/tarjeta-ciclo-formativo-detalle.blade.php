@props(['cicloFormativo'])

    <li class="rounded-lg bg-white p-4 shadow">

        <div class="space-y-3 sm:col-span-2">
            <h2 class="text-2xl font-semibold">
                <a href="{{ route('ciclos-formativos.show', $cicloFormativo->id) }}"> {{ $cicloFormativo->nombre }}</a>
            </h2>
            <p><strong>Código</strong> {{ $cicloFormativo->codigo }}</p>
            <p><strong>Familia Profesional</strong> {{ $cicloFormativo->familia->codigo }} - {{ $cicloFormativo->familia->nombre }}</p>
            <div @class([
                'font-bold',
                'text-blue-700' => $cicloFormativo->grado === 'basico',
                'text-yellow-400' => $cicloFormativo->grado === 'medio',
                'text-orange-700' => $cicloFormativo->grado === 'superior',
            ])>{{ $cicloFormativo->grado }}</div>
            <p><strong>Descripción</strong> {{ $cicloFormativo->descripcion }}</p>

            <p><strong>Módulos formativo:</strong></p>
            <ul class="list-disc list-inside">
                @forelse ($cicloFormativo->modulos as $modulo)
                    <li>{{ $modulo->codigo }} - {{ $modulo->nombre }}</li>
                @empty
                    <li>Este ciclo no tiene módulos.</li>
                @endforelse
            </ul>

            <div class="flex gap-3 pt-2">
            @auth
                <x-dopetrope.boton :href="route('ciclos-formativos.edit', $cicloFormativo->id)">
                    Editar Ciclo Formativo
                </x-dopetrope.boton>
            @endauth
                <x-dopetrope.boton :href="route('ciclos-formativos.index')" alt>
                    Volver al listado
                </x-dopetrope.boton>
            </div>
        </div>
    </li>

