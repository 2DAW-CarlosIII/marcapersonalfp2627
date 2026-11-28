<x-layout :id="$id">
    <h1>Modificar familia profesional {{ $id }}</h1>

    <x-formulario-familia-profesional
        :familiaProfesional="$familiaProfesional"
        :target="route('familias-profesionales.update', $id)"
        buttonMessage="Modificar familia profesional"
    />
</x-layout>
