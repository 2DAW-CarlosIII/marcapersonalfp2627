<x-layout>
    <h1>Nuevo ciclo formativo</h1>

    <x-formulario-ciclo-formativo
        :cicloFormativo="null"
        :target="route('ciclos-formativos.store')"
        buttonMessage="Añadir ciclo formativo"
    />
</x-layout>
