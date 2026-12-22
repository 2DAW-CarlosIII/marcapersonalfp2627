<x-layout :titulo="'Vista detalle proyecto ' . $proyecto->id">
    @isset($proyecto)
        <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-proyecto :proyecto="$proyecto" />
        </ul>
    @endisset
</x-layout>