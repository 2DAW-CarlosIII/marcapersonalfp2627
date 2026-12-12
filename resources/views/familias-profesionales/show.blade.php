<x-layout :titulo="'Vista detalle Familia Profesional ' . $familiaProfesional->id">
    @isset($familiaProfesional)
        <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-familia-profesional-detalle :familiaProfesional="$familiaProfesional" />
        </ul>
    @endisset
</x-layout>