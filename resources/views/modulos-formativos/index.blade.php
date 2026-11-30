<x-layout titulo="Módulos formativos">
    @auth
    <div class="mb-6">
        <x-dopetrope.boton :href="route('modulos-formativos.create')">
            Nuevo módulo formativo
        </x-dopetrope.boton>
    </div>
    @endauth

    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($modulosFormativos as $id => $moduloFormativo)
    <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$id" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>

