@props(['familiaProfesional'])

    <li class="rounded-lg bg-white p-4 shadow">

        <div class="space-y-3 sm:col-span-2">
            <h2 class="text-2xl font-semibold">
                <a href="{{ route('familias-profesionales.show', $familiaProfesional->id) }}"> {{ $familiaProfesional->nombre }}</a>
            </h2>
            <p><strong>Código</strong> {{ $familiaProfesional->codigo }}</p>
            <p><strong>Descripción</strong> {{ $familiaProfesional->descripcion }}</p>
            <p><strong>Ciclos formativo:</strong></p>
            <ul class="list-disc list-inside">
                @forelse ($familiaProfesional->ciclos as $ciclo)
                    <li>{{ $ciclo->codigo }} - {{ $ciclo->nombre }}</li>
                @empty
                    <li>Esta familia no tiene ciclos.</li>
                @endforelse
            </ul>

            <div class="flex gap-3 pt-2">
            @auth
                <x-dopetrope.boton :href="route('familias-profesionales.edit', $familiaProfesional->id)">
                    Editar Familia Profesional
                </x-dopetrope.boton>
            @endauth
                <x-dopetrope.boton :href="route('familias-profesionales.index')" alt>
                    Volver al listado
                </x-dopetrope.boton>
            </div>
        </div>
    </li>

