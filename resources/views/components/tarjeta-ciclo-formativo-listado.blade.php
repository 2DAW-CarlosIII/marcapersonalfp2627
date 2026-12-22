@props(['cicloFormativo'])

    <li class="rounded-lg bg-white p-4 shadow">

        <div class="space-y-3 sm:col-span-2">
            <p><strong>Código</strong> {{ $cicloFormativo->codigo }}</p>
            <h2 class="text-2xl font-semibold">{{ $cicloFormativo->nombre }}</h2>
            <div @class([
                'font-bold',
                'text-blue-700' => $cicloFormativo->grado === 'basico',
                'text-yellow-400' => $cicloFormativo->grado === 'medio',
                'text-orange-700' => $cicloFormativo->grado === 'superior',
            ])>{{ $cicloFormativo->grado }}</div>
            <p><strong>Familia profesional:</strong> {{ $cicloFormativo->familia->nombre }}</p>

            <div class="flex gap-3 pt-2">
                <x-dopetrope.boton :href="route('ciclos-formativos.show', $cicloFormativo->id)">
                    Detalles
                </x-dopetrope.boton>
            </div>
        </div>
    </li>

