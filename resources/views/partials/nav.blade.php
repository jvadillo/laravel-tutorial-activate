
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
            <a href="{{ route('activities.create') }}"
                @if (request()->routeIs('activities.create')) aria-current="page" @endif>Nueva actividad</a>
        </li>
        <li>
            <a href="{{ route('about') }}"
                @if (request()->routeIs('about')) aria-current="page" @endif>Sobre nosotros</a>
        </li>
        <li>
            <a href="{{ route('contact.create') }}"
                @if (request()->routeIs('contact.*')) aria-current="page" @endif>Contacto</a>
        </li>
        <li>
            <a href="{{ route('contact-messages.index') }}"
                @if (request()->routeIs('contact-messages.*')) aria-current="page" @endif>Mensajes</a>
        </li>
    </ul>
</nav>
