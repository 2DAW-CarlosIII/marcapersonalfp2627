<x-layout :id="$moduloFormativo->id">
    <h1>Modificar módulo formativo {{ $moduloFormativo->id }}</h1>

    <x-formulario-modulo-formativo
        :moduloFormativo="$moduloFormativo"
        :target="route('modulos-formativos.update', $moduloFormativo->id)"
        buttonMessage="Modificar módulo formativo"
    />
</x-layout>
