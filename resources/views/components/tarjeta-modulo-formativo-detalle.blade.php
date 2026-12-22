@props(['moduloFormativo'])

    <li class="rounded-lg bg-white p-4 shadow">

        <div class="space-y-3 sm:col-span-2">
            <h2 class="text-2xl font-semibold">
                <a href="{{ route('modulos-formativos.show', $moduloFormativo->id) }}"> {{ $moduloFormativo->nombre }}</a>
            </h2>
            <p><strong>Código</strong> {{ $moduloFormativo->codigo }}</p>
            <p><strong>Ciclo Formativo</strong> ({{ $moduloFormativo->ciclo->codigo }}) {{ $moduloFormativo->ciclo->nombre }}</p>
            <p><strong>Horas Totales</strong> {{ $moduloFormativo->horas_totales }}</p>
            <p><strong>Curso Escolar</strong> {{ $moduloFormativo->curso_escolar }}</p>
            <p><strong>Centro</strong> {{ $moduloFormativo->centro }}</p>
            <p><strong>Descripción</strong> {{ $moduloFormativo->descripcion }}</p>
            <p><strong>Docente</strong> {{ $moduloFormativo->docente?->name ?? 'Sin docente asignado' }}</p>

            <div class="flex gap-3 pt-2">
            @auth
                <x-dopetrope.boton :href="route('modulos-formativos.edit', $moduloFormativo->id)">
                    Editar Módulo Formativo
                </x-dopetrope.boton>
            @endauth
                <x-dopetrope.boton :href="route('modulos-formativos.index')" alt>
                    Volver al listado
                </x-dopetrope.boton>
            </div>
        </div>
    </li>
