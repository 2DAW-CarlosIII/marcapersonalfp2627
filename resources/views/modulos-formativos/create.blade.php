<x-layout>
    <h1>Nuevo módulo formativo</h1>

    <x-formulario-modulo-formativo
        :moduloFormativo="null"
        :target="route('modulos-formativos.store')"
        buttonMessage="Añadir módulo formativo"
    />
</x-layout>
