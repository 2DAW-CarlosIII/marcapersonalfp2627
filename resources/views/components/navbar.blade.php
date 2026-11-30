<nav class="bg-white shadow">
    <div class="mx-auto flex max-w-5xl items-center gap-6 px-6 py-3">
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/mp-logo.png') }}" alt="marcapersonalFP" class="h-12">
        </a>
        <a href="{{ route('proyectos.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('proyectos.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('proyectos.*'),
        ])>Proyectos</a>
        <a href="{{ route('familias-profesionales.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('familias-profesionales.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('familias-profesionales.*'),
        ])>Familias Profesionales</a>
        <a href="{{ route('ciclos-formativos.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('ciclos-formativos.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('ciclos-formativos.*'),
        ])>Ciclos Formativos</a>
        <a href="{{ route('modulos-formativos.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('modulos-formativos.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('modulos-formativos.*'),
        ])>Módulos Formativos</a>
        <a href="{{ route('perfil') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('perfil'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('perfil'),
        ])>Mi perfil</a>
        <div class="ml-auto">
        @auth
            <span class="text-gray-600">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-gray-900">Salir</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Entrar</a>
            <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900">Registrarse</a>
        @endguest
        </div>
    </div>
</nav>
