<x-layout :id="$id">
    <h1>Perfil</h1>
    <p>Visualizar el currículo
        @isset($id)
            de {{ $id }}
        @else
            propio
        @endisset
    </p>

    <p>Nombre: {{ $usuario->name }}</p>
    <p>Ciclo: {{ $usuario->curriculo?->ciclo?->nombre ?? 'No tiene currículo' }}</p>
    <p>Vídeo: {{ $usuario->curriculo?->video_curriculum ?? 'No tiene currículo' }}</p>
    <p>Proyectos en los que participa:</p>
    <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($usuario->proyectos as $proyecto)
            <x-tarjeta-proyecto :proyecto="$proyecto" />
        @empty
            <li>No participa en ningún proyecto.</li>
        @endforelse
    </ul>
</x-layout>
