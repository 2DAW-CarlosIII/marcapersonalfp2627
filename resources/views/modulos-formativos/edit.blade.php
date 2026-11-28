<x-layout :id="$id">
    <h1>Modificar módulo formativo {{ $id }}</h1>

    <x-formulario-modulo-formativo
        :moduloFormativo="$moduloFormativo"
        :target="route('modulos-formativos.update', $id)"
        buttonMessage="Modificar módulo formativo"
    />
</x-layout>
