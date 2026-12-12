<x-layout titulo="Ciclos formativos">
    <div class="mb-6">
       Hay {{ $ciclosFormativos->count() }} ciclos formativos.
       <x-dopetrope.boton :href="route('ciclos-formativos.index')" alt>
           Mostrar todos
        </x-dopetrope.boton>
    @auth
        <x-dopetrope.boton :href="route('ciclos-formativos.create')">
            Nuevo ciclo formativo
        </x-dopetrope.boton>
    @endauth
    </div>

    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($ciclosFormativos as $cicloFormativo)
    <x-tarjeta-ciclo-formativo-listado :cicloFormativo="$cicloFormativo" />
    @empty
        <li>Todavía no hay Ciclos Formativos.</li>
    @endforelse
    </ul>
</x-layout>

