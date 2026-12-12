<x-layout titulo="Familias profesionales">
    <div class="mb-6">
        Hay {{ $familiasProfesionales->count() }} familias profesionales.
        <x-dopetrope.boton :href="route('familias-profesionales.index')" alt>
            Mostrar todos
        </x-dopetrope.boton>
    @auth
        <x-dopetrope.boton :href="route('familias-profesionales.create')">
            Nueva familia profesional
        </x-dopetrope.boton>
    @endauth
    </div>

    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($familiasProfesionales as $familiaProfesional)
    <x-tarjeta-familia-profesional-listado :familiaProfesional="$familiaProfesional" />
    @empty
        <li>Todavía no hay Familias Profesionales.</li>
    @endforelse
    </ul>
</x-layout>

