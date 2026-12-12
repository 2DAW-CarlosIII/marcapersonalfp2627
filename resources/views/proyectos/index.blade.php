<x-layout titulo="Listado proyectos">
    <div class="mb-6">
    Hay {{ $proyectos->count() }} proyectos.
        <x-dopetrope.boton :href="route('proyectos.index')" alt>
            Mostrar todos
        </x-dopetrope.boton>
    
    @auth
        <x-dopetrope.boton :href="route('familias-profesionales.create')">
            Nueva familia profesional
        </x-dopetrope.boton>
    @endauth
    </div>
    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($proyectos as $proyecto)
    <x-tarjeta-proyecto :proyecto="$proyecto" />
    @empty
        <li>Todavía no hay proyectos.</li>
    @endforelse
    </ul>
</x-layout>

