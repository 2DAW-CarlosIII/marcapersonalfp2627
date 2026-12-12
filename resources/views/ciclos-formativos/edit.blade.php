<x-layout :id="$cicloFormativo->id">
    <h1>Modificar ciclo formativo {{ $cicloFormativo->id }}</h1>

    <x-formulario-ciclo-formativo
        :cicloFormativo="$cicloFormativo"
        :target="route('ciclos-formativos.update', $cicloFormativo->id)"
        buttonMessage="Modificar ciclo formativo"
    />
</x-layout>
