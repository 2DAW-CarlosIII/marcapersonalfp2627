<x-layout :id="$familiaProfesional->id">
    <h1>Modificar familia profesional {{ $familiaProfesional->id }}</h1>

    <x-formulario-familia-profesional
        :familiaProfesional="$familiaProfesional"
        :target="route('familias-profesionales.update', $familiaProfesional->id)"
        buttonMessage="Modificar familia profesional"
    />
</x-layout>
