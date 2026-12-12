<x-layout :titulo="'Vista detalle Ciclo Formativo ' . $cicloFormativo->id">
    @isset($cicloFormativo)
        <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-ciclo-formativo-detalle :cicloFormativo="$cicloFormativo" />
        </ul>
    @endisset
</x-layout>