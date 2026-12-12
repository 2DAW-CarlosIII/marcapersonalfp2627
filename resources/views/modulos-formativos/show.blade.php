<x-layout :titulo="'Vista detalle Módulo Formativo ' . $moduloFormativo->id">
    @isset($moduloFormativo)
        <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-modulo-formativo-detalle :moduloFormativo="$moduloFormativo" />
        </ul>
    @endisset
</x-layout>