<x-layout titulo="Módulos formativos">
    <div class="mb-6">
        Hay {{ $modulosFormativos->count() }} módulos formativos.
        <x-dopetrope.boton :href="route('modulos-formativos.index')" alt>
            Mostrar todos
        </x-dopetrope.boton>
    @auth
        <x-dopetrope.boton :href="route('modulos-formativos.create')">
            Nuevo módulo formativo
        </x-dopetrope.boton>
    @endauth
    </div>

    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($modulosFormativos as $moduloFormativo)
    <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>

