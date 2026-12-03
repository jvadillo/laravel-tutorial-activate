<nav>
    <ul>
        <li><a href="{{ route('home') }}"><strong>{{ config('app.name') }}</strong></a></li>
    </ul>
    <ul>
        <li>
            <a href="{{ route('home') }}"
                @if (request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
        </li>
        <li>
            <a href="{{ route('activities.index') }}"
                @if (request()->routeIs('activities.index', 'activities.show')) aria-current="page" @endif>Actividades</a>
        </li>
        <li>
            <a href="{{ route('about') }}"
                @if (request()->routeIs('about')) aria-current="page" @endif>Sobre nosotros</a>
        </li>
        <li>
            <a href="{{ route('contact.create') }}"
                @if (request()->routeIs('contact.*')) aria-current="page" @endif>Contacto</a>
        </li>

        {{-- Ocultar un enlace no protege nada: la protección de verdad es el middleware de la ruta --}}

        {{-- Gate access-admin: solo la administración ve el enlace --}}
        @can('access-admin')
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    @if (request()->routeIs('admin.*')) aria-current="page" @endif>Administración</a>
            </li>
        @endcan

        @auth
            <li>
                <a href="{{ route('activities.create') }}"
                    @if (request()->routeIs('activities.create')) aria-current="page" @endif>Nueva actividad</a>
            </li>
            <li>
                <a href="{{ route('profile.edit') }}"
                    @if (request()->routeIs('profile.*')) aria-current="page" @endif>👤 {{ auth()->user()->name }}</a>
            </li>
            <li>
                {{-- Logout: formulario POST con @csrf, nunca un enlace --}}
                <form method="POST" action="{{ route('logout') }}" class="nav-form">
                    @csrf
                    <button type="submit" class="secondary outline">Salir</button>
                </form>
            </li>
        @endauth

        @guest
            <li><a href="{{ route('login') }}"
                @if (request()->routeIs('login')) aria-current="page" @endif>Entrar</a></li>
            <li><a href="{{ route('register') }}" role="button">Crear cuenta</a></li>
        @endguest
    </ul>
</nav>
