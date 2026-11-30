<x-layout titulo="Ciclos formativos">
    <div class="mb-6">
    @auth
        <x-dopetrope.boton :href="route('ciclos-formativos.create')">
            Nuevo ciclo formativo
        </x-dopetrope.boton>
    @endauth
    </div>

    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($ciclosFormativos as $id => $cicloFormativo)
    <x-tarjeta-ciclo-formativo-listado :cicloFormativo="$cicloFormativo" :id="$id" />
    @empty
        <li>Todavía no hay Ciclos Formativos.</li>
    @endforelse
    </ul>
</x-layout>

