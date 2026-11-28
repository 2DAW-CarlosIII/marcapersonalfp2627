<x-layout :id="$id">
    <h1>Modificar ciclo formativo {{ $id }}</h1>

    <x-formulario-ciclo-formativo
        :cicloFormativo="$cicloFormativo"
        :target="route('ciclos-formativos.update', $id)"
        buttonMessage="Modificar ciclo formativo"
    />
</x-layout>
