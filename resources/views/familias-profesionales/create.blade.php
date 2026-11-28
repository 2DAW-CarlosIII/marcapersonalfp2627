<x-layout>
    <h1>Nueva familia profesional</h1>

    <x-formulario-familia-profesional
        :familiaProfesional="null"
        :target="route('familias-profesionales.store')"
        buttonMessage="Añadir familia profesional"
    />
</x-layout>
