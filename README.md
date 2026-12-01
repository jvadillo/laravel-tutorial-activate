# Actívate · Tutorial de Laravel paso a paso

**Actívate** es una aplicación web para consultar las actividades de un centro educativo (talleres, charlas, excursiones, deporte…), ver quién las organiza y quién se ha apuntado.

Este README es un **tutorial guiado** para que alguien que **nunca ha usado Laravel** construya la aplicación desde cero y llegue al mismo resultado que el último tag del repositorio (`sesion-06`).

> Tecnologías: **Laravel 13**, **PHP 8.3+**, **MySQL**, **Blade** y **Pico.css**.

---

## Índice

0. [Cómo usar este repositorio y sus tags](#0-cómo-usar-este-repositorio-y-sus-tags)
1. [Preparar el entorno y crear el proyecto](#1-preparar-el-entorno-y-crear-el-proyecto)
2. [Conceptos básicos: cómo funciona Laravel](#2-conceptos-básicos-cómo-funciona-laravel)
3. [Sesión 1-3 → tag `sesion-03`: rutas, controladores y vistas Blade](#3-sesiones-1-3--tag-sesion-03-rutas-controladores-y-vistas-blade)
4. [Sesión 4 → tag `sesion-04`: base de datos, migraciones y Eloquent](#4-sesión-4--tag-sesion-04-base-de-datos-migraciones-y-eloquent)
5. [Sesión 5 → tag `sesion-05`: relaciones, factories y seeders](#5-sesión-5--tag-sesion-05-relaciones-factories-y-seeders)
6. [Sesión 6 → tag `sesion-06`: formularios y validación](#6-sesión-6--tag-sesion-06-formularios-y-validación)
7. [Chuleta de comandos](#7-chuleta-de-comandos)
8. [Problemas frecuentes](#8-problemas-frecuentes)
9. [Glosario](#9-glosario)

---

## 0. Cómo usar este repositorio y sus tags

Cada **tag** de Git es una "foto" del proyecto al final de una sesión:

| Tag         | Qué se ha conseguido |
|-------------|----------------------|
| `sesion-03` | Web navegable con rutas, controladores, layout, componentes Blade. Los datos están **escritos a mano** en arrays PHP. |
| `sesion-04` | Los datos pasan a una **base de datos** (migraciones + modelos Eloquent + seeder). |
| `sesion-05` | **Relaciones** entre modelos (categoría, organizador, asistentes), **factories**, datos falsos masivos, paginación y página de perfil de usuario. |
| `sesion-06` | **Formularios** para publicar actividades y para contactar: **CSRF**, **validación** con mensajes en castellano, `old()`, `@error`, **mensajes flash**, un componente de formulario y tests de formularios. |

Para ver el código de cualquier sesión:

```bash
git clone https://github.com/jvadillo/laravel-tutorial-activate.git
cd laravel-tutorial-activate

git tag                       # lista los tags
git checkout sesion-03        # salta al estado de la sesión 3
git diff sesion-03 sesion-04  # ver qué cambió entre la sesión 3 y la 4
git checkout main             # volver a la última versión
```

**Recomendación:** no copies el código del repo directamente. Sigue los pasos de este README en tu propio proyecto y usa los tags solo para comparar cuando algo no te funcione.

---

## 1. Preparar el entorno y crear el proyecto

### 1.1. Instalar las herramientas

Necesitas:

- **PHP 8.3 o superior** con las extensiones habituales (`pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `xml`, `curl`…). `pdo_sqlite` solo la usan los tests (ver [4.9](#49-que-los-tests-no-rompan)).
- **Composer**: el gestor de paquetes de PHP.
- **MySQL** (o MariaDB, que es compatible): el servidor de base de datos.
- **El instalador de Laravel** (opcional, pero cómodo).
- **Node.js** (opcional en este tutorial; no lo usamos porque cargamos el CSS desde un CDN).
- Un editor (VS Code con la extensión *Laravel* o *PHP Intelephense* va muy bien).

La forma más rápida de instalarlo todo es [**Laravel Herd**](https://herd.laravel.com) (Windows/macOS), [**Laragon**](https://laragon.org) (Windows) o el script oficial de [php.new](https://php.new):

```bash
# macOS
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.4)"
# Windows (PowerShell como administrador)
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))
# Linux
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.4)"
```

Comprueba que funciona:

```bash
php -v
composer -V
laravel --version
```

#### Instalar MySQL

Depende de cómo hayas instalado PHP:

- **Laragon**: MySQL **ya viene incluido**. Al pulsar **Start All** se arrancan el servidor web y MySQL. El usuario es `root` y **no tiene contraseña**. Para ver y editar la base de datos con una interfaz gráfica tienes dos opciones:
  - **HeidiSQL**: viene con Laragon. Pulsa el botón **Database** de la ventana principal y se abrirá ya conectado a MySQL.
  - **phpMyAdmin**: añádelo desde *Menú → Tools → Quick add → phpMyAdmin* y ábrelo en <http://localhost/phpmyadmin> (usuario `root`, contraseña vacía).
- **Herd**: MySQL solo viene en Herd Pro (de pago). Con la versión gratuita, instala [**DBngin**](https://dbngin.com) (gratis), crea un servicio MySQL y pulsa *Start*. Usuario `root`, sin contraseña.
- **php.new / Linux / macOS**: instala el servidor por tu cuenta:

  ```bash
  # Ubuntu / Debian
  sudo apt install mysql-server
  # macOS (con Homebrew)
  brew install mysql && brew services start mysql
  ```

  En Ubuntu, `root` solo puede entrar con `sudo mysql`, así que conviene crear un usuario propio para la aplicación (ver [1.4](#14-crear-la-base-de-datos)).

Si no usas Laragon, puedes gestionar la base de datos con [**HeidiSQL**](https://www.heidisql.com) (Windows), [**DBeaver**](https://dbeaver.io) (todos los sistemas) o la extensión *Database Client* de VS Code.

### 1.2. Crear el proyecto

```bash
laravel new activate
```

El asistente te hará algunas preguntas. Elige:

- *Starter kit*: **None** (queremos aprender desde cero).
- *Testing framework*: **PHPUnit**.
- *Database*: **MySQL**.
- Si te pregunta si quieres ejecutar las migraciones por defecto (*run the default database migrations*): contesta **no**. Primero revisaremos el `.env` y las ejecutaremos en la sesión 4.
- Si te pregunta por ejecutar `npm install`: puedes decir que sí o que no, no lo necesitamos.

> Alternativa sin el instalador: `composer create-project laravel/laravel activate`. Este comando deja configurado SQLite por defecto, pero lo cambiaremos a MySQL en el `.env` (paso 1.3).

Ahora arranca la aplicación. Cómo hacerlo depende de cómo hayas instalado PHP:

**Con php.new o Herd: el servidor de desarrollo de Laravel**

Entra en la carpeta y arranca el servidor de desarrollo:

```bash
cd activate
php artisan serve
```

Abre <http://localhost:8000> y verás la página de bienvenida de Laravel. 🎉

**Con Laragon: no hace falta `php artisan serve`**

Laragon trae su propio servidor web (Apache o Nginx), que sirve todos los proyectos que haya dentro de `C:\laragon\www`:

1. Abre Laragon y pulsa **Start All** (arranca el servidor web y MySQL).
2. Pulsa **Terminal**: se abre una consola que ya está en `C:\laragon\www` y tiene PHP y Composer disponibles. Crea el proyecto ahí con el comando de arriba (`laravel new activate` o `composer create-project laravel/laravel activate`).
3. Laragon crea automáticamente un dominio para cada carpeta de `www`. Abre <http://activate.test> y verás la página de bienvenida de Laravel. 🎉 Si no carga, pulsa **Reload** en Laragon para que detecte el proyecto nuevo.

> Comprueba en *Menú → PHP → Version* que Laragon usa PHP 8.3 o superior. A lo largo del tutorial verás direcciones como `http://localhost:8000/activities`: con Laragon, cámbialas por `http://activate.test/activities`.

### 1.3. Configurar el archivo `.env`

El archivo `.env` (en la raíz) guarda la configuración de **tu** máquina. Nunca se sube a Git. Edita estas líneas:

```dotenv
APP_NAME="Actívate"
APP_URL=http://localhost:8000

APP_LOCALE=es
APP_FAKER_LOCALE=es_ES

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=activate
DB_USERNAME=root
DB_PASSWORD=
```

- `APP_URL` es la dirección de tu aplicación. Con Laragon, pon `APP_URL=http://activate.test`.
- Las líneas `DB_*` indican a qué servidor MySQL conectarse, qué base de datos usar y con qué usuario. Si creaste el proyecto con `composer create-project`, estas líneas vienen comentadas con `#`: quítale el `#` a cada una. Con Laragon, Herd + DBngin o Homebrew sirven tal cual (`root` sin contraseña); si creaste un usuario propio, pon aquí su nombre y contraseña.
- `APP_NAME` aparecerá en el título y el menú (lo leemos con `config('app.name')`).
- `APP_LOCALE=es` hace que las fechas salgan en castellano ("sábado 5 de diciembre").
- `APP_FAKER_LOCALE=es_ES` hará que los datos falsos de la sesión 5 tengan nombres españoles.

> Si cambias el `.env` con el servidor arrancado y no ves el cambio, para el servidor (`Ctrl+C`) y vuelve a lanzarlo. Con Laragon no hay que reiniciar nada: basta con recargar la página.

### 1.4. Crear la base de datos

La base de datos `activate` tiene que existir en MySQL. Tienes tres formas de crearla:

- **Desde Laravel** (la más sencilla): en la sesión 4, al ejecutar `php artisan migrate` por primera vez, Laravel detecta que no existe y te pregunta si quieres crearla. Responde `yes`.
- **Con HeidiSQL o phpMyAdmin**: clic derecho sobre la conexión → *Crear nuevo → Base de datos* (HeidiSQL), o pestaña *Bases de datos* (phpMyAdmin). Llámala `activate` y elige el cotejamiento `utf8mb4_unicode_ci`.
- **Con SQL**, desde la consola de MySQL (`mysql -u root`, o `sudo mysql` en Ubuntu):

  ```sql
  CREATE DATABASE activate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

  -- Opcional: un usuario propio para la aplicación (necesario en Ubuntu)
  CREATE USER 'activate'@'localhost' IDENTIFIED BY 'secret';
  GRANT ALL PRIVILEGES ON activate.* TO 'activate'@'localhost';
  ```

  Si creas el usuario, pon `DB_USERNAME=activate` y `DB_PASSWORD=secret` en el `.env`.

Si ya la has creado con HeidiSQL, phpMyAdmin o SQL, comprueba que Laravel se conecta:

```bash
php artisan db:show
```

Si ves los datos de la conexión (MySQL, base de datos `activate`…), todo está listo. Si da error, mira la tabla de [problemas frecuentes](#8-problemas-frecuentes).

> ¿Te había creado `composer create-project` un archivo `database/database.sqlite`? Ya no lo necesitas; puedes borrarlo.

---

## 2. Conceptos básicos: cómo funciona Laravel

### 2.1. El ciclo de una petición

```
Navegador ──► routes/web.php ──► Controlador ──► Modelo (BD)
                                      │
                                      ▼
Navegador ◄────────────────────── Vista Blade (HTML)
```

1. El usuario visita una URL, por ejemplo `/activities`.
2. Laravel busca en **`routes/web.php`** qué hacer con esa URL.
3. La ruta llama a un **controlador**, que prepara los datos (en la sesión 4 los pedirá a un **modelo**, que habla con la base de datos).
4. El controlador devuelve una **vista** (plantilla Blade) que genera el HTML.

Esto es el patrón **MVC** (Modelo – Vista – Controlador).

### 2.2. Carpetas importantes

| Carpeta / archivo           | Para qué sirve |
|-----------------------------|----------------|
| `routes/web.php`            | Las URLs de la web. |
| `app/Http/Controllers/`     | Los controladores. |
| `app/Models/`               | Los modelos (una clase por tabla). |
| `resources/views/`          | Las vistas Blade (`*.blade.php`). |
| `database/migrations/`      | La estructura de las tablas, en código. |
| `database/seeders/`         | Código que rellena la BD con datos iniciales. |
| `database/factories/`       | "Fábricas" de datos falsos. |
| `public/`                   | Lo único accesible directamente desde el navegador (CSS, JS, imágenes). |
| `.env`                      | Configuración local (BD, nombre de la app…). |

### 2.3. Artisan

`php artisan` es la herramienta de línea de comandos de Laravel. La usarás constantemente:

```bash
php artisan list             # ver todos los comandos
php artisan route:list       # ver todas las rutas registradas
php artisan make:controller  # crear un controlador
```

---

## 3. Sesiones 1-3 → tag `sesion-03`: rutas, controladores y vistas Blade

**Objetivo:** una web con portada, listado de actividades, detalle de actividad, listado por categoría y página "Sobre nosotros". De momento los datos están en arrays PHP (aún no hay base de datos).

### 3.1. Primeras rutas

Abre `routes/web.php`. Una ruta asocia **método HTTP + URL** con **lo que hay que hacer**:

```php
Route::get('/hola', function () {
    return 'Hola mundo';
});
```

Visita <http://localhost:8000/hola>. Así de sencillo. Pero escribir toda la lógica dentro de `routes/web.php` no escala: para eso están los **controladores** y las **vistas**.

Para páginas **estáticas** (sin lógica) existe un atajo, `Route::view()`, que muestra directamente una vista:

```php
Route::view('/about', 'about')->name('about');
```

- `'/about'` es la URL.
- `'about'` es la vista `resources/views/about.blade.php`.
- `->name('about')` le da un **nombre** a la ruta. Así, en lugar de escribir la URL a mano en los enlaces, usaremos `route('about')`. Si algún día cambias la URL, los enlaces seguirán funcionando.

### 3.2. Crear los controladores

```bash
php artisan make:controller HomeController --invokable
php artisan make:controller ActivityController
php artisan make:controller CategoryController
```

- `HomeController` es **invocable**: tiene un único método `__invoke()`. Útil cuando un controlador solo hace una cosa (mostrar la portada).
- Los otros dos tendrán varios métodos (`index`, `show`).

#### `app/Http/Controllers/ActivityController.php`

De momento los datos son un array de prueba:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    /**
     * Datos de prueba. En la sesión 4 los sustituiremos por la base de datos.
     */
    private function activities(): array
    {
        return [
            1 => ['id' => 1, 'title' => 'Taller de Git y GitHub', 'category' => 'taller', 'location' => 'Aula 101', 'starts_at' => '2026-12-02 16:00', 'capacity' => 20],
            2 => ['id' => 2, 'title' => 'Charla: ciberseguridad para developers', 'category' => 'charla', 'location' => 'Salón de actos', 'starts_at' => '2026-12-05 11:00', 'capacity' => 120],
            3 => ['id' => 3, 'title' => 'Excursión al Museo de la Ciencia', 'category' => 'excursion', 'location' => 'Salida desde la entrada principal', 'starts_at' => '2026-12-12 09:00', 'capacity' => 45],
            4 => ['id' => 4, 'title' => 'Torneo de fútbol sala', 'category' => 'deporte', 'location' => 'Polideportivo', 'starts_at' => '2026-12-15 17:30', 'capacity' => 40],
            5 => ['id' => 5, 'title' => 'Taller de Docker desde cero', 'category' => 'taller', 'location' => 'Laboratorio 2', 'starts_at' => '2027-01-14 16:00', 'capacity' => 18],
        ];
    }

    public function index(Request $request): View
    {
        return view('activities.index', [
            'activities' => $this->activities(),
        ]);
    }

    public function show(int $id): View
    {
        $activity = $this->activities()[$id] ?? null;

        if ($activity === null) {
            abort(404);   // "Página no encontrada"
        }

        return view('activities.show', ['activity' => $activity]);
    }
}
```

Puntos clave:

- `view('activities.index', [...])` carga `resources/views/activities/index.blade.php`. El punto equivale a una carpeta.
- El segundo parámetro es un array con las **variables que recibirá la vista**: la clave `'activities'` se convierte en `$activities` dentro de la plantilla.
- `abort(404)` corta la ejecución y muestra la página de error 404.

#### `app/Http/Controllers/CategoryController.php`

Copia el mismo método privado `activities()` y añade:

```php
public function show(string $slug): View
{
    $activities = array_filter(
        $this->activities(),
        fn (array $activity) => $activity['category'] === $slug
    );

    abort_if(empty($activities), 404);

    return view('categories.show', [
        'activities' => $activities,
        'slug' => $slug,
    ]);
}
```

#### `app/Http/Controllers/HomeController.php`

Copia el método `activities()` y en `__invoke()` devuelve solo las 3 primeras:

```php
public function __invoke(): View
{
    return view('home', [
        'activities' => array_slice($this->activities(), 0, 3),
    ]);
}
```

> Sí, estamos repitiendo el array en tres controladores. Es feo a propósito: en la sesión 4 la base de datos resolverá esta duplicación.

### 3.3. Registrar las rutas

Sustituye el contenido de `routes/web.php`:

```php
<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Controlador invocable: Laravel ejecuta automáticamente __invoke().
Route::get('/', HomeController::class)->name('home');

// Route::view() se usa para páginas estáticas que no necesitan lógica.
Route::view('/about', 'about')->name('about');

// Redirección permanente (301) de la URL en castellano a la buena.
Route::permanentRedirect('/actividades', '/activities');

Route::get('/activities', [ActivityController::class, 'index'])
    ->name('activities.index');

Route::get('/activities/{id}', [ActivityController::class, 'show'])
    ->whereNumber('id')
    ->name('activities.show');

Route::get('/categories/{slug}', [CategoryController::class, 'show'])
    ->where('slug', '[a-z-]+')
    ->name('categories.show');
```

Novedades:

- **Parámetros de ruta**: `{id}` y `{slug}` son partes variables de la URL. Laravel se los pasa al método del controlador con el mismo nombre (`show(int $id)`).
- **Restricciones**: `whereNumber('id')` solo acepta números; `where('slug', '[a-z-]+')` usa una expresión regular (minúsculas y guiones). Si no se cumple → 404.
- **Convención de nombres**: `recurso.acción` (`activities.index`, `activities.show`).

Comprueba tus rutas:

```bash
php artisan route:list --except-vendor
```

> 💡 **Extra:** cuando varias rutas comparten controlador, prefijo y nombre, se pueden agrupar (en el repo está comentado como ejemplo):
>
> ```php
> Route::controller(ActivityController::class)
>     ->prefix('activities')
>     ->name('activities.')
>     ->group(function () {
>         Route::get('/', 'index')->name('index');
>         Route::get('/{id}', 'show')->whereNumber('id')->name('show');
>     });
> ```

### 3.4. Blade: el motor de plantillas

Blade es HTML con superpoderes. Lo esencial:

| Sintaxis | Qué hace |
|----------|----------|
| `{{ $variable }}` | Imprime un valor **escapando** el HTML (protege de ataques XSS). |
| `@if (...) ... @else ... @endif` | Condicionales. |
| `@foreach ($lista as $item) ... @endforeach` | Bucles. |
| `@forelse ... @empty ... @endforelse` | Bucle con caso "lista vacía". |
| `@include('partials.nav')` | Inserta otra vista. |
| `<x-nombre>` | Usa un **componente** (`resources/views/components/nombre.blade.php`). |

### 3.5. El layout (plantilla común)

Todas las páginas comparten cabecera, menú y pie. En vez de repetirlos, creamos un **componente layout**.

Crea `resources/views/components/layout.blade.php`:

```blade
@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ? $title . ' · ' : '' }}{{ config('app.name') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="container">
        @include('partials.nav')
    </header>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="container">
        <small>&copy; {{ date('Y') }} {{ config('app.name') }}</small>
    </footer>
</body>
</html>
```

- `@props(['title' => null])` declara que el componente acepta un atributo `title` (opcional).
- `{{ $slot }}` es el hueco donde irá el contenido de cada página.
- **Pico.css** se carga desde un CDN: da un aspecto decente con HTML semántico, sin escribir clases.
- `asset('css/app.css')` genera la URL a `public/css/app.css`, nuestra hoja de estilos propia.

Cualquier página se escribe así:

```blade
<x-layout title="Mi página">
    <h1>Hola</h1>
</x-layout>
```

### 3.6. El menú (partial)

Crea `resources/views/partials/nav.blade.php`:

```blade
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
                @if (request()->routeIs('activities.*')) aria-current="page" @endif>Actividades</a>
        </li>
        <li>
            <a href="{{ route('about') }}"
                @if (request()->routeIs('about')) aria-current="page" @endif>Sobre nosotros</a>
        </li>
    </ul>
</nav>
```

- `route('home')` genera la URL a partir del **nombre** de la ruta.
- `request()->routeIs('activities.*')` comprueba si estamos en alguna ruta cuyo nombre empieza por `activities.` para marcar el enlace activo.

### 3.7. Un componente reutilizable: la tarjeta de actividad

La tarjeta de una actividad aparece en la portada, el listado y las categorías. La convertimos en componente.

Crea `resources/views/components/activity-card.blade.php`:

```blade
@props(['activity'])

<article {{ $attributes->merge(['class' => 'activity-card']) }}>
    <header>
        <a href="{{ route('categories.show', ['slug' => $activity['category']]) }}" class="activity-card__category">
            {{ $activity['category'] }}
        </a>
    </header>

    <h3>
        <a href="{{ route('activities.show', $activity['id']) }}">{{ $activity['title'] }}</a>
    </h3>

    <p>
        <small>{{ $activity['starts_at'] }} · {{ $activity['location'] }}</small>
    </p>

    {{ $slot }}
</article>
```

- `$attributes->merge([...])` permite que quien use el componente le añada clases extra: `<x-activity-card class="activity-card--featured" />` acabará con `class="activity-card activity-card--featured"`.
- Para pasar una **variable PHP** a un componente se usan los **dos puntos**: `:activity="$activity"`. Sin los dos puntos se pasaría el texto literal `"$activity"`.

### 3.8. Las vistas de cada página

**`resources/views/home.blade.php`**

```blade
<x-layout title="Inicio">
    <hgroup>
        <h1>Bienvenido a {{ config('app.name') }}</h1>
        <p>Talleres, charlas, excursiones y deporte: apúntate a las actividades del centro.</p>
    </hgroup>

    <h2>Próximas actividades</h2>

    <div class="cards">
        @foreach ($activities as $activity)
            <x-activity-card :activity="$activity" class="activity-card--featured" />
        @endforeach
    </div>

    <p><a href="{{ route('activities.index') }}" role="button">Ver todas las actividades</a></p>
</x-layout>
```

**`resources/views/activities/index.blade.php`**

```blade
<x-layout title="Actividades">
    <h1>Próximas actividades</h1>

    <div class="cards">
        @foreach ($activities as $activity)
            <x-activity-card :activity="$activity" />
        @endforeach
    </div>
</x-layout>
```

**`resources/views/activities/show.blade.php`** (fíjate en `:title`, título dinámico):

```blade
<x-layout :title="$activity['title']">
    <p><a href="{{ route('activities.index') }}">← Volver al listado</a></p>

    <h1>{{ $activity['title'] }}</h1>

    <article>
        <ul>
            <li>
                <strong>Categoría:</strong>
                <a href="{{ route('categories.show', ['slug' => $activity['category']]) }}">
                    {{ $activity['category'] }}
                </a>
            </li>
            <li><strong>Lugar:</strong> {{ $activity['location'] }}</li>
            <li><strong>Fecha:</strong> {{ $activity['starts_at'] }}</li>
            <li><strong>Plazas:</strong> {{ $activity['capacity'] }}</li>
        </ul>
    </article>
</x-layout>
```

**`resources/views/categories/show.blade.php`**

```blade
<x-layout :title="'Categoría: ' . $slug">
    <p><a href="{{ route('activities.index') }}">← Volver a actividades</a></p>

    <h1>Categoría: {{ $slug }}</h1>

    @if (empty($activities))
        <p>No hay resultados para esta búsqueda.</p>
    @else
        <div class="cards">
            @foreach ($activities as $activity)
                <x-activity-card :activity="$activity" />
            @endforeach
        </div>
    @endif
</x-layout>
```

**`resources/views/about.blade.php`**

```blade
<x-layout title="Sobre nosotros">
    <h1>Sobre nosotros</h1>
    <p>{{ config('app.name') }} es la aplicación para descubrir y apuntarte a las actividades del centro: talleres, charlas, excursiones y deporte.</p>
</x-layout>
```

### 3.9. Estilos propios

Crea `public/css/app.css` (se carga después de Pico.css, así que lo sobrescribe):

```css
/* Estilos propios de Actívate (se cargan después de Pico.css) */

h1 {
    color: #e53935;
}

nav [aria-current="page"] {
    font-weight: bold;
    text-decoration: underline;
}

footer {
    margin-top: 2rem;
    text-align: center;
    color: var(--pico-muted-color);
}

/* Rejilla de tarjetas */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: var(--pico-spacing);
    margin-bottom: var(--pico-spacing);
}

.activity-card {
    margin: 0;
}

.activity-card h3 {
    margin-bottom: 0.5rem;
    font-size: 1.15rem;
}

.activity-card__category {
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 0.05em;
}

.activity-card--featured {
    border-top: 4px solid #e53935;
}
```

### ✅ Comprueba la sesión 3

- <http://localhost:8000> → portada con 3 tarjetas.
- <http://localhost:8000/activities> → las 5 actividades.
- <http://localhost:8000/activities/2> → detalle.
- <http://localhost:8000/activities/99> → **404**.
- <http://localhost:8000/activities/abc> → **404** (no es un número).
- <http://localhost:8000/categories/taller> → 2 talleres.
- <http://localhost:8000/actividades> → te redirige a `/activities`.
- El menú marca la sección en la que estás.

Compara con el repo: `git diff sesion-03 -- resources routes app`.

---

## 4. Sesión 4 → tag `sesion-04`: base de datos, migraciones y Eloquent

**Objetivo:** eliminar los arrays repetidos y guardar categorías y actividades en una **base de datos MySQL**.

### 4.1. ¿Qué son las migraciones?

Una **migración** es un archivo PHP que describe un cambio en la estructura de la base de datos (crear una tabla, añadir una columna…). Ventajas:

- La estructura de la BD queda **versionada en Git** junto al código.
- Cualquier compañero reproduce la misma BD con un solo comando.

Laravel ya trae migraciones para `users`, `cache` y `jobs`. Ejecútalas:

```bash
php artisan migrate
```

Las tablas se crean en la base de datos que pusiste en `DB_DATABASE` (`activate`). Si aún no existe, Laravel te preguntará si quieres crearla: responde `yes`. Abre HeidiSQL o phpMyAdmin y verás las tablas nuevas, entre ellas `migrations`, donde Laravel apunta qué migraciones ya ha ejecutado.

### 4.2. Crear modelos y migraciones

Un **modelo** Eloquent es una clase PHP que representa una tabla. Por convención, el modelo `Category` (singular, PascalCase) ↔ tabla `categories` (plural, snake_case).

```bash
php artisan make:model Category -m
php artisan make:model Activity -m
```

La opción `-m` crea también la migración. **El orden importa**: `activities` tendrá una clave foránea a `categories`, así que `categories` debe crearse antes.

#### Migración de `categories`

En `database/migrations/xxxx_create_categories_table.php`:

```php
public function up(): void
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();   // "excursion", "deporte"... para las URLs
        $table->timestamps();               // created_at y updated_at
    });
}
```

#### Migración de `activities`

```php
public function up(): void
{
    Schema::create('activities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();      // quien organiza
        $table->foreignId('category_id')->constrained()->restrictOnDelete(); // ¡protegida!
        $table->string('title');
        $table->text('description');
        $table->string('location');
        $table->dateTime('starts_at');
        $table->unsignedSmallInteger('capacity');
        $table->timestamps();
    });
}
```

- `foreignId('user_id')->constrained()` crea la columna y una **clave foránea** a `users.id`.
- `cascadeOnDelete()`: si se borra el usuario, se borran sus actividades.
- `restrictOnDelete()`: **no** se puede borrar una categoría mientras tenga actividades.

Ejecuta las migraciones:

```bash
php artisan migrate
```

Comandos útiles:

```bash
php artisan migrate:status     # qué migraciones se han ejecutado
php artisan migrate:rollback   # deshace el último lote
php artisan migrate:fresh      # BORRA todas las tablas y vuelve a migrar (solo en desarrollo)
```

### 4.3. Los modelos

**`app/Models/Category.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug'])]
class Category extends Model
{
    //
}
```

**`app/Models/Activity.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category_id', 'title', 'description', 'location', 'starts_at', 'capacity'])]
class Activity extends Model
{
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
        ];
    }
}
```

- **`#[Fillable([...])]`** (atributo PHP, novedad de Laravel 13; en versiones anteriores era `protected $fillable = [...]`) lista los campos que se pueden rellenar de golpe con `Model::create([...])`. Es una protección contra la **asignación masiva**: fíjate en que `user_id` **no** está, para que nadie pueda hacerse pasar por otro organizador enviando un formulario manipulado.
- **`casts()`**: `starts_at` se convertirá automáticamente en un objeto fecha (*Carbon*), con el que podremos formatear la fecha cómodamente.

### 4.4. Rellenar la BD con un seeder

Un **seeder** inserta datos iniciales. Edita `database/seeders/DatabaseSeeder.php`:

```php
<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $ana = User::factory()->create([
            'name' => 'Ana García',
            'email' => 'ana@example.com',
        ]);

        $categories = collect([
            ['name' => 'Taller', 'slug' => 'taller'],
            ['name' => 'Charla', 'slug' => 'charla'],
            ['name' => 'Excursión', 'slug' => 'excursion'],
            ['name' => 'Deporte', 'slug' => 'deporte'],
        ])->mapWithKeys(fn (array $category) => [
            $category['slug'] => Category::create($category),
        ]);

        $activities = [
            ['category_id' => $categories['taller']->id, 'title' => 'Taller de Git y GitHub', 'description' => 'Aprende control de versiones con Git.', 'location' => 'Aula 101', 'starts_at' => '2026-11-20 16:00:00', 'capacity' => 20],
            ['category_id' => $categories['charla']->id, 'title' => 'Ciberseguridad para developers', 'description' => 'Buenas prácticas para proteger aplicaciones.', 'location' => 'Salón de actos', 'starts_at' => '2026-12-05 11:00:00', 'capacity' => 120],
            ['category_id' => $categories['excursion']->id, 'title' => 'Museo de la Ciencia', 'description' => 'Visita guiada por las instalaciones.', 'location' => 'Entrada principal', 'starts_at' => '2026-12-12 09:00:00', 'capacity' => 45],
            ['category_id' => $categories['deporte']->id, 'title' => 'Torneo de fútbol sala', 'description' => 'Competición deportiva entre estudiantes.', 'location' => 'Polideportivo', 'starts_at' => '2026-12-15 17:30:00', 'capacity' => 40],
            ['category_id' => $categories['taller']->id, 'title' => 'Taller de Docker desde cero', 'description' => 'Primeros pasos con contenedores.', 'location' => 'Laboratorio 2', 'starts_at' => '2027-01-14 16:00:00', 'capacity' => 18],
        ];

        foreach ($activities as $activity) {
            $model = new Activity($activity);   // rellena los campos "fillable"
            $model->user_id = $ana->id;         // user_id no es fillable: se asigna a mano
            $model->save();
        }
    }
}
```

Ejecuta:

```bash
php artisan migrate:fresh --seed
```

Abre la tabla `activities` en HeidiSQL o phpMyAdmin (pulsa *Actualizar* si ya la tenías abierta) y verás las 5 actividades.

### 4.5. Explorar los datos con Tinker

`tinker` es una consola interactiva para probar código PHP contra tu aplicación:

```bash
php artisan tinker
```

```php
> App\Models\Activity::count();
= 5
> App\Models\Activity::first()->title;
= "Taller de Git y GitHub"
> App\Models\Activity::where('capacity', '>', 40)->pluck('title');
> App\Models\Category::where('slug', 'taller')->first();
```

Escribe `exit` para salir.

### 4.6. Controladores con Eloquent

Ahora los controladores piden los datos a los modelos. ¡Adiós a los arrays duplicados!

**`ActivityController`**

```php
<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = Activity::orderBy('starts_at')->get();

        return view('activities.index', compact('activities'));
    }

    public function show(Activity $activity): View
    {
        return view('activities.show', compact('activity'));
    }
}
```

- `compact('activities')` es un atajo de PHP equivalente a `['activities' => $activities]`.
- **Route Model Binding**: en `show(Activity $activity)` ya no recibimos un id, sino **el modelo directamente**. Laravel lee el `{activity}` de la URL, busca la actividad con ese id y, si no existe, devuelve un **404 automáticamente**. Ya no hace falta `abort(404)`.

**`CategoryController`**

```php
<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        $activities = Activity::where('category_id', $category->id)
            ->orderBy('starts_at')
            ->get();

        return view('categories.show', compact('category', 'activities'));
    }
}
```

**`HomeController`**

```php
public function __invoke(): View
{
    $activities = Activity::orderBy('starts_at')->take(3)->get();

    return view('home', compact('activities'));
}
```

(No olvides `use App\Models\Activity;` arriba.)

### 4.7. Rutas con Route Model Binding

En `routes/web.php` cambia las rutas de detalle:

```php
Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');

Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');
```

- `{activity}` debe llamarse **igual** que el parámetro del método (`Activity $activity`).
- `{category:slug}` indica que la categoría se busca por la columna `slug` en lugar de por `id` → `/categories/taller`.
- Las restricciones `whereNumber` / `where` ya no son necesarias: si no hay registro, 404.

### 4.8. Adaptar las vistas: de arrays a objetos

Con arrays escribíamos `$activity['title']`; con modelos se usa la **flecha**: `$activity->title`.

**`components/activity-card.blade.php`** (de momento sin la categoría, la recuperaremos en la sesión 5 con las relaciones):

```blade
@props(['activity'])

<article {{ $attributes->merge(['class' => 'activity-card']) }}>
    <h3>
        <a href="{{ route('activities.show', $activity) }}">{{ $activity->title }}</a>
    </h3>

    <p>
        <small>
            {{ $activity->starts_at->translatedFormat('j \d\e F, H:i') }} · {{ $activity->location }}
        </small>
    </p>

    {{ $slot }}
</article>
```

- `route('activities.show', $activity)`: se puede pasar el **modelo entero**; Laravel extrae el id.
- `translatedFormat(...)` funciona porque `starts_at` está en `casts()`. Con `APP_LOCALE=es` mostrará "5 de diciembre, 11:00". (`\d\e` escapa las letras para que se impriman literalmente: "de").

**`activities/show.blade.php`**

```blade
<x-layout :title="$activity->title">
    <p><a href="{{ route('activities.index') }}">← Volver al listado</a></p>

    <h1>{{ $activity->title }}</h1>

    <article>
        <ul>
            <li><strong>Lugar:</strong> {{ $activity->location }}</li>
            <li>
                <strong>Fecha:</strong>
                {{ $activity->starts_at->translatedFormat('l j \d\e F, H:i') }}
            </li>
            <li><strong>Plazas:</strong> {{ $activity->capacity }}</li>
        </ul>
    </article>
</x-layout>
```

**`categories/show.blade.php`** — ahora recibe `$category` (objeto) y `$activities` es una **Collection**, no un array:

```blade
<x-layout :title="'Categoría: ' . $category->name">
    <p><a href="{{ route('activities.index') }}">← Volver a actividades</a></p>

    <h1>Categoría: {{ $category->name }}</h1>

    @if ($activities->isEmpty())
        <p>No hay resultados para esta categoría.</p>
    @else
        <div class="cards">
            @foreach ($activities as $activity)
                <x-activity-card :activity="$activity" />
            @endforeach
        </div>
    @endif
</x-layout>
```

### 4.9. Que los tests no rompan

El test de ejemplo (`tests/Feature/ExampleTest.php`) visita `/`, y la portada ahora consulta la BD. Añade el trait `RefreshDatabase`, que crea una BD limpia para cada test:

```php
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    // ...
}
```

```bash
php artisan test
```

> **¿Los tests borran mi base de datos MySQL?** No. `RefreshDatabase` vacía la BD en cada test, por eso el archivo `phpunit.xml` hace que los tests usen otra base de datos: una **SQLite en memoria** (`DB_CONNECTION=sqlite` y `DB_DATABASE=:memory:`). Es muy rápida, desaparece al terminar y tus datos de MySQL quedan intactos. Por eso PHP necesita también la extensión `pdo_sqlite`.

### ✅ Comprueba la sesión 4

- `php artisan migrate:fresh --seed` funciona sin errores.
- `/activities` muestra las 5 actividades ordenadas por fecha y con fecha en castellano.
- `/activities/1` funciona; `/activities/999` da 404.
- `/categories/taller` funciona; `/categories/inventada` da 404.
- `php artisan test` en verde.

Compara: `git diff sesion-03 sesion-04`.

---

## 5. Sesión 5 → tag `sesion-05`: relaciones, factories y seeders

**Objetivo:** conectar los modelos entre sí:

- Una **categoría** tiene muchas actividades (1:N).
- Una **actividad** tiene un **organizador** (usuario) (N:1).
- Una actividad tiene muchos **asistentes** y un usuario puede apuntarse a muchas actividades (**N:M**).

Además: datos falsos realistas con **factories**, el problema **N+1**, **paginación** y una página de **perfil de usuario**.

```
 categories 1 ───── N activities N ───── 1 users        (organizador)
                         │
                         N
                         │
                    activity_user  (tabla pivote)
                         │
                         N
                         │
                       users                             (asistentes)
```

### 5.1. Tabla pivote para la relación N:M

Una relación *muchos a muchos* necesita una tabla intermedia. Por convención se llama con los dos modelos en singular y **orden alfabético**: `activity_user`.

```bash
php artisan make:migration create_activity_user_table
```

```php
public function up(): void
{
    Schema::create('activity_user', function (Blueprint $table) {
        $table->id();
        $table->foreignId('activity_id')->constrained()->restrictOnDelete();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->timestamps();

        $table->unique(['activity_id', 'user_id']); // un usuario solo puede inscribirse una vez
    });
}
```

### 5.2. Definir las relaciones en los modelos

Las relaciones son **métodos** del modelo.

**`app/Models/Category.php`**

```php
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug'])]
class Category extends Model
{
    use HasFactory;

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }
}
```

**`app/Models/Activity.php`**

```php
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['category_id', 'title', 'description', 'location', 'starts_at', 'capacity'])]
class Activity extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Usuario que organiza la actividad (la columna es user_id, no organizer_id).
     */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Usuarios inscritos en la actividad (tabla pivote activity_user).
     */
    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
```

**`app/Models/User.php`** (añade al final de la clase):

```php
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Actividades que organiza el usuario.
 */
public function organizedActivities(): HasMany
{
    return $this->hasMany(Activity::class, 'user_id');
}

/**
 * Actividades a las que el usuario se ha inscrito (tabla pivote activity_user).
 */
public function joinedActivities(): BelongsToMany
{
    return $this->belongsToMany(Activity::class)->withTimestamps();
}
```

Lo importante:

- Si el método se llama como la convención (`category()` → columna `category_id`), Laravel lo deduce todo.
- Si usamos un nombre más expresivo (`organizer()`, `organizedActivities()`), hay que indicar la columna: `'user_id'`.
- `withTimestamps()` rellena `created_at` / `updated_at` en la tabla pivote (así sabemos **cuándo** se apuntó alguien).

Uso desde código:

```php
$activity->category->name;            // como propiedad: devuelve el modelo/colección
$activity->attendees->count();
$category->activities()->where(...);  // como método: devuelve una consulta que puedes seguir filtrando
$activity->attendees()->attach([3, 5]); // inscribir usuarios 3 y 5
```

### 5.3. Factories: datos falsos a lo grande

Una **factory** define cómo crear un modelo con datos inventados. Laravel trae `UserFactory`; creamos las otras:

```bash
php artisan make:factory CategoryFactory --model=Category
php artisan make:factory ActivityFactory --model=Activity
```

> Para que `Model::factory()` funcione, el modelo debe usar el trait `HasFactory` (ya lo añadimos arriba).

**`database/factories/CategoryFactory.php`**

```php
public function definition(): array
{
    $name = fake()->unique()->word();

    return [
        'name' => ucfirst($name),
        'slug' => Str::slug($name),
    ];
}
```

**`database/factories/ActivityFactory.php`**

```php
public function definition(): array
{
    return [
        'user_id' => User::factory(),            // si no se indica, crea uno
        'category_id' => Category::factory(),
        'title' => 'Taller de '.fake()->randomElement(['Git', 'Docker', 'Vue', 'Laravel', 'Linux', 'Figma']),
        'description' => fake()->paragraph(),
        'location' => fake()->randomElement(['Aula 101', 'Laboratorio 2', 'Salón de actos', 'Polideportivo', 'Biblioteca']),
        'starts_at' => fake()->dateTimeBetween('+1 day', '+3 months'),
        'capacity' => fake()->numberBetween(10, 60),
    ];
}

/**
 * State: actividad pasada.
 */
public function past(): static
{
    return $this->state(fn () => [
        'starts_at' => fake()->dateTimeBetween('-3 months', '-1 day'),
    ]);
}
```

- `fake()` es la librería **Faker**: genera nombres, párrafos, fechas…
- Un **state** (`past()`) es una variante de la factory: `Activity::factory()->past()->create()`.

Pruébalo en tinker:

```php
> App\Models\Activity::factory()->make();      // crea el objeto SIN guardarlo
> App\Models\Activity::factory(3)->create();   // crea y guarda 3 (y sus usuarios y categorías)
```

### 5.4. Nuevo seeder con factories

Sustituye el `run()` de `DatabaseSeeder` (añade `use Illuminate\Support\Str;`):

```php
public function run(): void
{
    // 1. Crear las categorías
    $categoryNames = ['Taller', 'Charla', 'Excursión', 'Deporte', 'Hackathon'];
    $categories = [];

    foreach ($categoryNames as $name) {
        $categories[] = Category::create([
            'name' => $name,
            'slug' => Str::slug($name),   // "Excursión" -> "excursion"
        ]);
    }

    // 2. Crear usuarios
    $demo = User::factory()->create([
        'name' => 'Usuario Demo',
        'email' => 'demo@activate.test',
    ]);

    $users = User::factory(10)->create();
    $users->push($demo);

    // 3. Crear actividades futuras
    $activities = Activity::factory(24)
        ->recycle($users)
        ->recycle($categories)
        ->create();

    // 4. Crear actividades pasadas
    Activity::factory(6)
        ->past()
        ->recycle($users)
        ->recycle($categories)
        ->create();

    // 5. Asignar asistentes a cada actividad
    foreach ($activities as $activity) {
        // Usuarios que no son el organizador
        $availableUsers = [];
        foreach ($users as $user) {
            if ($user->id != $activity->user_id) {
                $availableUsers[] = $user->id;
            }
        }
        // Entre 0 y 6 asistentes aleatorios
        $numberOfAttendees = rand(0, 6);
        $attendees = collect($availableUsers)
            ->random(min($numberOfAttendees, count($availableUsers)));

        $activity->attendees()->attach($attendees);
    }

    // 6. Categoría sin actividades (para ver el estado vacío)
    Category::create(['name' => 'Cultura', 'slug' => 'cultura']);
}
```

- **`recycle($users)`**: en vez de crear un usuario nuevo por cada actividad (lo que haría `User::factory()` en la definición), **reutiliza** usuarios y categorías existentes elegidos al azar.
- **`attach()`** inserta filas en la tabla pivote.

```bash
php artisan migrate:fresh --seed
```

### 5.5. El problema N+1 y el *eager loading*

Si en el listado de 24 actividades la tarjeta muestra `$activity->category->name` y `$activity->organizer->name`, Laravel hace:

- 1 consulta para traer las actividades, **+**
- 1 consulta por cada actividad para su categoría, **+**
- 1 consulta por cada actividad para su organizador.

¡49 consultas! Esto es el **problema N+1**. La solución es la **carga anticipada** (*eager loading*) con `with()`: 3 consultas en total, da igual cuántas actividades haya.

Para no caer en él sin darnos cuenta, le pedimos a Laravel que **lance una excepción** si accedemos a una relación no cargada (solo fuera de producción). En `app/Providers/AppServiceProvider.php`:

```php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;

public function boot(): void
{
    // En desarrollo, un N+1 lanza una excepción
    Model::preventLazyLoading(! app()->isProduction());
    Paginator::defaultView('pagination::bootstrap-4');
}
```

`Paginator::defaultView(...)` elige una plantilla de paginación sencilla (HTML con `<ul>`), que se ve bien con Pico.css (la de por defecto usa clases de Tailwind).

### 5.6. Controladores con relaciones

**`ActivityController`**

```php
public function index(Request $request): View
{
    $activities = Activity::with(['category', 'organizer'])  // eager loading
        ->withCount('attendees')                              // añade $activity->attendees_count
        ->where('starts_at', '>=', now())                     // solo futuras
        ->orderBy('starts_at')
        ->paginate(8)                                         // 8 por página
        ->withQueryString();                                  // mantiene ?param=... al paginar

    return view('activities.index', compact('activities'));
}

public function show(Activity $activity): View
{
    $activity->load(['category', 'organizer', 'attendees']);   // eager loading a posteriori

    return view('activities.show', compact('activity'));
}
```

- `withCount('attendees')` cuenta los inscritos **en SQL** sin traerlos todos, y lo deja en `attendees_count`.
- `paginate(8)` devuelve solo 8 resultados y la información para pintar los enlaces de página (`?page=2`).
- `load()` es el equivalente de `with()` cuando ya tienes el modelo (aquí nos lo dio el Route Model Binding).

**`CategoryController`** — usamos la relación en lugar de `where('category_id', ...)`:

```php
public function show(Category $category): View
{
    $activities = $category->activities()
        ->with(['category', 'organizer'])
        ->withCount('attendees')
        ->where('starts_at', '>=', now())
        ->orderBy('starts_at')
        ->get();

    return view('categories.show', compact('category', 'activities'));
}
```

(Ya puedes quitar `use App\Models\Activity;` de este controlador.)

**`HomeController`**

```php
public function __invoke(): View
{
    $activities = Activity::with(['category', 'organizer'])
        ->withCount('attendees')
        ->where('starts_at', '>=', now())
        ->orderBy('starts_at')
        ->take(3)
        ->get();

    return view('home', compact('activities'));
}
```

**Nuevo `UserController`** (perfil público de un usuario):

```bash
php artisan make:controller UserController
```

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(User $user): View
    {
        $activities = $user->organizedActivities()
            ->with(['category', 'organizer'])
            ->withCount('attendees')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        $joinedActivitiesCount = $user->joinedActivities()->count();

        return view('users.show', compact('user', 'activities', 'joinedActivitiesCount'));
    }
}
```

### 5.7. Nueva ruta

En `routes/web.php`:

```php
use App\Http\Controllers\UserController;

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');
```

### 5.8. Vistas con relaciones

**`components/activity-card.blade.php`** — recuperamos la categoría y añadimos organizador y plazas libres:

```blade
@props(['activity'])

<article {{ $attributes->merge(['class' => 'activity-card']) }}>
    <header>
        <a href="{{ route('categories.show', $activity->category) }}" class="activity-card__category">
            {{ $activity->category->name }}
        </a>
    </header>

    <h3>
        <a href="{{ route('activities.show', $activity) }}">{{ $activity->title }}</a>
    </h3>

    <p>
        <small>
            {{ $activity->starts_at->translatedFormat('j \d\e F, H:i') }} · {{ $activity->location }}
        </small>
    </p>

    <p>
        <small>
            Organiza: <a href="{{ route('users.show', $activity->organizer) }}">{{ $activity->organizer->name }}</a>
            · Plazas libres: {{ $activity->capacity - $activity->attendees_count }}
        </small>
    </p>

    {{ $slot }}
</article>
```

> `route('categories.show', $activity->category)` genera `/categories/taller` porque la ruta usa `{category:slug}`.

**`activities/index.blade.php`** — añade los enlaces de paginación debajo de la rejilla:

```blade
    </div>

    {{ $activities->links() }}
</x-layout>
```

**`activities/show.blade.php`**

```blade
<x-layout :title="$activity->title">
    <p><a href="{{ route('activities.index') }}">← Volver al listado</a></p>

    <p>
        <a href="{{ route('categories.show', $activity->category) }}" class="activity-card__category">
            {{ $activity->category->name }}
        </a>
    </p>

    <h1>{{ $activity->title }}</h1>

    <article>
        <p>{{ $activity->description }}</p>

        <ul>
            <li><strong>Lugar:</strong> {{ $activity->location }}</li>
            <li>
                <strong>Fecha:</strong>
                {{ $activity->starts_at->translatedFormat('l j \d\e F, H:i') }}
            </li>
            <li>
                <strong>Organiza:</strong>
                <a href="{{ route('users.show', $activity->organizer) }}">{{ $activity->organizer->name }}</a>
            </li>
        </ul>
    </article>

    <h2>Asistentes</h2>

    <p>👥 Inscritos: {{ $activity->attendees->count() }} / {{ $activity->capacity }}</p>

    <ul>
        @forelse ($activity->attendees as $attendee)
            <li>{{ $attendee->name }}
                <small>(desde {{ $attendee->pivot->created_at->diffForHumans() }})</small></li>
        @empty
            <li>Todavía no hay nadie inscrito.</li>
        @endforelse
    </ul>
</x-layout>
```

- `$attendee->pivot` da acceso a las columnas de la tabla pivote (aquí, cuándo se inscribió).
- `diffForHumans()` muestra fechas relativas: "hace 2 minutos".

**`categories/show.blade.php`** — añade el contador y cambia el mensaje vacío:

```blade
    <h1>Categoría: {{ $category->name }}</h1>

    <p>Actividades próximas: {{ $activities->count() }}</p>

    @if ($activities->isEmpty())
        <p>Todavía no hay actividades próximas en esta categoría.</p>
    @else
        ...
```

**Nueva vista `users/show.blade.php`**

```blade
<x-layout :title="$user->name">
    <p><a href="{{ route('activities.index') }}">← Volver a actividades</a></p>

    <hgroup>
        <h1>{{ $user->name }}</h1>
        <p>Miembro desde {{ $user->created_at->diffForHumans() }}</p>
    </hgroup>

    <p>Se ha apuntado a {{ $joinedActivitiesCount }} actividades.</p>

    <h2>Actividades que organiza</h2>

    @if ($activities->isEmpty())
        <p>No organiza ninguna actividad próxima.</p>
    @else
        <div class="cards">
            @foreach ($activities as $activity)
                <x-activity-card :activity="$activity" />
            @endforeach
        </div>
    @endif
</x-layout>
```

### ✅ Comprueba la sesión 5

```bash
php artisan migrate:fresh --seed
php artisan serve
```

- `/activities` muestra 8 actividades **futuras** por página, con enlaces de paginación. Las 6 pasadas no aparecen.
- Cada tarjeta muestra categoría, organizador y plazas libres.
- `/activities/{id}` muestra descripción, organizador y la lista de asistentes con "desde hace…".
- Al pulsar en un organizador vas a `/users/{id}` con sus actividades.
- `/categories/cultura` muestra el mensaje de "Todavía no hay actividades próximas".
- **Experimento:** quita `'organizer'` del `with()` en `ActivityController@index` y recarga: verás la excepción `LazyLoadingViolationException`. ¡Eso es `preventLazyLoading` avisándote de un N+1! Vuelve a ponerlo.

Compara con el resultado final: `git diff sesion-04 sesion-05`.

---

## 6. Sesión 6 → tag `sesion-06`: formularios y validación

**Objetivo:** que los usuarios puedan **enviar datos** a la aplicación:

- Un formulario para **publicar una actividad** (`/activities/create`).
- Un formulario de **contacto** (`/contact`) que guarda los mensajes en una tabla nueva.

Por el camino veremos la protección **CSRF**, la **validación** en el servidor, cómo **conservar lo escrito** cuando hay errores, los **mensajes flash**, los mensajes de error **en castellano** y cómo **probar formularios** con tests.

### 6.1. Cómo funciona un formulario en Laravel

Cada formulario necesita **dos rutas**: una `GET` que muestra el formulario y una `POST` que recibe los datos.

```
GET  /activities/create ──► create() ──► vista con el <form>

POST /activities ──► store() ──► validar ──✗──► vuelve al formulario con los errores y lo escrito
                                    │
                                    ✓
                                    └──► guardar en la BD ──► redirect a /activities/{id} + mensaje "Actividad publicada."
```

Después de guardar **siempre redirigimos** en lugar de devolver una vista. Es el patrón **POST/Redirect/GET**: si el usuario pulsa F5 en la página final, el navegador repite el `GET` (inofensivo) y no el `POST`, así que la actividad no se crea dos veces.

Los nombres `create` (mostrar el formulario) y `store` (guardar) son los que usa Laravel por convención, igual que `index` y `show`.

### 6.2. Las rutas

En `routes/web.php`, añade las rutas del formulario de actividades **antes** de la de `show`:

```php
// create va ANTES que /{activity}: si no, "create" se interpretaría como un id → 404
Route::get('/activities/create', [ActivityController::class, 'create'])
    ->name('activities.create');

Route::post('/activities', [ActivityController::class, 'store'])
    ->name('activities.store');

Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');
```

Laravel prueba las rutas **en orden** y se queda con la primera que encaja. `/activities/{activity}` encaja con cualquier cosa, incluido `/activities/create`: si estuviera primero, el Route Model Binding buscaría una actividad con id `create`, no la encontraría y daría un 404.

Fíjate en que `activities.index` (`GET /activities`) y `activities.store` (`POST /activities`) comparten URL: lo que las distingue es el **método HTTP**.

### 6.3. El formulario de actividades

Añade el método `create()` a `ActivityController`. Solo tiene que pasar las categorías a la vista para rellenar el `<select>`:

```php
use App\Models\Category;

public function create(): View
{
    return view('activities.create', [
        'categories' => Category::orderBy('name')->get(),
    ]);
}
```

Crea `resources/views/activities/create.blade.php`:

```blade
<x-layout title="Nueva actividad">
    <h1>Nueva actividad</h1>

    {{-- novalidate: desactivamos la validación HTML5 para comprobar la del servidor --}}
    <form method="POST" action="{{ route('activities.store') }}" novalidate>
        @csrf

        <label for="title">Título</label>
        <input id="title" name="title" value="{{ old('title') }}"
            @error('title') aria-invalid="true" @enderror>
        @error('title')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="4"
            @error('description') aria-invalid="true" @enderror>{{ old('description') }}</textarea>
        @error('description')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="location">Lugar</label>
        <input id="location" name="location" value="{{ old('location') }}"
            @error('location') aria-invalid="true" @enderror>
        @error('location')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <div class="grid">
            <div>
                <label for="starts_at">Fecha</label>
                <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}"
                    @error('starts_at') aria-invalid="true" @enderror>
                @error('starts_at')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="capacity">Plazas</label>
                <input type="number" id="capacity" name="capacity" min="1" max="500" value="{{ old('capacity') }}"
                    @error('capacity') aria-invalid="true" @enderror>
                @error('capacity')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <label for="category_id">Categoría</label>
        <select id="category_id" name="category_id"
            @error('category_id') aria-invalid="true" @enderror>
            <option value="">Elige una categoría…</option>
            @foreach ($categories as $category)
                {{-- == y no ===: old() devuelve "3" y el id es 3 --}}
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <button>Publicar</button>
    </form>
</x-layout>
```

Las piezas nuevas:

- **`@csrf`** añade un campo oculto `_token`. Laravel rechaza cualquier `POST` que no lo lleve (error **419 Page Expired**). Así otra web no puede enviar formularios a tu aplicación en nombre de tus usuarios: es la protección contra ataques **CSRF** (*Cross-Site Request Forgery*).
- El atributo **`name`** de cada campo es la clave con la que llega el dato al servidor (`title`, `category_id`…). Usamos los mismos nombres que las columnas de la tabla.
- **`old('title')`** devuelve lo que el usuario había escrito si la validación falló. Sin él, el formulario aparecería vacío cada vez que hay un error.
- **`@error('title') ... @enderror`** solo pinta su contenido si ese campo tiene un error. Dentro, `$message` es el texto del error.
- `aria-invalid="true"` hace que Pico.css marque el campo en rojo (y avisa a los lectores de pantalla).
- `@selected(...)` escribe `selected` en la opción elegida.
- **`novalidate`** desactiva la validación del navegador (por ejemplo, los `min` y `max` del campo numérico). La dejamos desactivada para poder **probar la validación del servidor**, que es la que de verdad protege la aplicación: la del navegador se salta fácilmente.

Añade a `public/css/app.css` el estilo de los errores:

```css
/* Errores de validación bajo cada campo */
.field-error {
    display: block;
    margin-top: -0.5rem;
    margin-bottom: var(--pico-spacing);
    color: var(--pico-del-color);
}
```

### 6.4. Validar y guardar

Añade el método `store()` a `ActivityController` (y los `use` de `User` y `RedirectResponse`):

```php
use App\Models\User;
use Illuminate\Http\RedirectResponse;

public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'min:5', 'max:120'],
        'description' => ['required', 'string', 'min:20'],
        'location' => ['required', 'string', 'max:120'],
        'starts_at' => ['required', 'date', 'after:now'],
        'capacity' => ['required', 'integer', 'min:1', 'max:500'],
        'category_id' => ['required', 'integer', 'exists:categories,id'],
    ], [
        'starts_at.after' => 'La actividad tiene que programarse en el futuro.',
    ], [
        'title' => 'título',
        'description' => 'descripción',
        'location' => 'lugar',
        'starts_at' => 'fecha de inicio',
        'capacity' => 'plazas',
        'category_id' => 'categoría',
    ]);

    // ⚠️ Provisional: hasta la sesión 8 (autenticación) organiza el usuario demo
    $organizer = User::where('email', 'demo@activate.test')->firstOrFail();

    // Guardamos $validated, nunca $request->all(): lo que no está en las reglas no llega a la BD
    $activity = $organizer->organizedActivities()->create($validated);

    // Patrón POST/Redirect/GET + mensaje flash
    return redirect()->route('activities.show', $activity)
        ->with('success', 'Actividad publicada.');
}
```

**`$request->validate()`** recibe tres arrays:

1. Las **reglas** de cada campo.
2. **Mensajes personalizados** (opcional), con el formato `campo.regla`.
3. **Nombres de los campos** para los mensajes (opcional): así el error dice "El campo *título* es obligatorio" y no "El campo *title*…".

Si **alguna regla falla**, `validate()` no sigue: redirige automáticamente al formulario con los errores (que llegan a la vista en `$errors` y en `@error`) y con lo escrito (que recupera `old()`). Si **todo es correcto**, devuelve un array solo con los campos validados.

Las reglas que usamos:

| Regla | Qué comprueba |
|-------|---------------|
| `required` | Que el campo venga y no esté vacío. |
| `string`, `integer`, `date` | El tipo de dato. |
| `min:5`, `max:120` | En textos, la longitud; en números, el valor. |
| `after:now` | Que la fecha sea posterior al momento actual. |
| `exists:categories,id` | Que exista una fila en `categories` con ese `id`. Evita que alguien envíe una categoría inventada. |

Dos detalles de seguridad:

- Guardamos **`$validated`** y no `$request->all()`. Si alguien manipula el formulario y añade un campo `user_id`, no está en las reglas, así que no llega a `create()`.
- `user_id` tampoco está en el `#[Fillable]` del modelo `Activity` (sesión 4). Lo rellena la relación: `$organizer->organizedActivities()->create(...)` crea la actividad con `user_id` igual al id de `$organizer`.

De momento todavía no hay usuarios con sesión iniciada, así que **todas las actividades las organiza el usuario demo** que crea el seeder de la sesión 5. `firstOrFail()` da un 404 si no existe (por ejemplo, si no has ejecutado el seeder). En la sesión de autenticación lo cambiaremos por el usuario conectado.

### 6.5. Mensajes flash

`->with('success', 'Actividad publicada.')` guarda un mensaje en la **sesión** que solo dura **una petición**: la siguiente página lo puede leer y después desaparece. Por eso se llama mensaje *flash*.

Crea `resources/views/partials/flash.blade.php`:

```blade
@if (session('success'))
    <div class="flash flash--success" role="status">{{ session('success') }}</div>
@endif
```

Inclúyelo en el layout (`components/layout.blade.php`), justo encima del contenido, para que funcione en todas las páginas:

```blade
<main class="container">
    @include('partials.flash')

    {{ $slot }}
</main>
```

Y dale estilo en `public/css/app.css`:

```css
/* Mensajes flash (partials/flash.blade.php) */
.flash {
    padding: var(--pico-spacing);
    margin-bottom: var(--pico-spacing);
    border-radius: var(--pico-border-radius);
}

.flash--success {
    background: #e8f5e9;
    border-left: 4px solid #2e7d32;
    color: #1b5e20;
}
```

### 6.6. Mensajes de validación en castellano

Laravel trae los mensajes de error en inglés ("The title field is required."). El paquete [Laravel Lang](https://laravel-lang.com) tiene las traducciones a muchos idiomas. Instálalo y añade el castellano:

```bash
composer require laravel-lang/common --dev
php artisan lang:add es
```

Se crea la carpeta `lang/` con `lang/es.json` y `lang/es/validation.php`, `auth.php`, `pagination.php`… Como en el `.env` tenemos `APP_LOCALE=es` (paso 1.3), Laravel los usará automáticamente: "El campo título es obligatorio."

Si un mensaje no te gusta, puedes cambiarlo directamente en `lang/es/validation.php`, o solo para un formulario con el segundo array de `validate()`, como hicimos con `starts_at.after`.

### 6.7. El formulario de contacto

El formulario de contacto guarda los mensajes en una tabla nueva, así que necesitamos modelo, migración y controlador:

```bash
php artisan make:model ContactMessage -m
php artisan make:controller ContactController
```

**La migración** (`database/migrations/xxxx_create_contact_messages_table.php`):

```php
public function up(): void
{
    Schema::create('contact_messages', function (Blueprint $table) {
        $table->id();
        $table->string('name', 100);
        $table->string('email');
        $table->string('subject', 20);
        $table->text('message');
        $table->timestamps();
    });
}
```

```bash
php artisan migrate
```

**El modelo** (`app/Models/ContactMessage.php`). Los asuntos posibles están en una constante: la usaremos para pintar el `<select>` y para validar.

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'subject', 'message'])]
class ContactMessage extends Model
{
    /**
     * Valores permitidos para el asunto, con su etiqueta para el <select>.
     *
     * @var array<string, string>
     */
    public const SUBJECTS = [
        'duda' => 'Duda',
        'propuesta' => 'Propuesta',
        'incidencia' => 'Incidencia',
    ];
}
```

**El controlador** (`app/Http/Controllers/ContactController.php`):

```php
<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact.create', [
            'subjects' => ContactMessage::SUBJECTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'subject' => ['required', Rule::in(array_keys(ContactMessage::SUBJECTS))],
            'message' => ['required', 'string', 'min:20', 'max:2000'],
            'privacy' => ['accepted'],
        ], [
            'privacy.accepted' => 'Debes aceptar la política de privacidad.',
        ], [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'subject' => 'asunto',
            'message' => 'mensaje',
            'privacy' => 'política de privacidad',
        ]);

        // privacy se valida pero no se guarda: no es una columna de la tabla
        ContactMessage::create(Arr::except($validated, 'privacy'));

        return redirect()->route('contact.create')
            ->with('success', 'Gracias por tu mensaje. Te responderemos pronto.');
    }
}
```

- `email` comprueba que el texto tenga formato de correo.
- `Rule::in([...])` solo acepta los valores de la lista (`duda`, `propuesta`, `incidencia`). Un `<select>` se puede manipular desde el navegador, así que hay que validarlo igualmente.
- `accepted` exige que la casilla esté marcada (valor `1`, `on`, `yes` o `true`). Una casilla sin marcar **no se envía**, por eso `required` no serviría.
- `Arr::except($validated, 'privacy')` quita `privacy` antes de guardar, porque no es una columna de la tabla.

**Las rutas**, en `routes/web.php`:

```php
use App\Http\Controllers\ContactController;

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');
```

**Un componente para no repetir.** En el formulario de actividades, cada campo repetía lo mismo: `<label>`, `<input>` con `old()`, `aria-invalid` y el bloque `@error`. Lo convertimos en un componente. Crea `resources/views/components/form/input.blade.php`:

```blade
@props(['name', 'label', 'type' => 'text'])

<label for="{{ $name }}">{{ $label }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}"
    @error($name) aria-invalid="true" @enderror
    {{ $attributes }}>
@error($name)
    <small class="field-error">{{ $message }}</small>
@enderror
```

- Al estar en la subcarpeta `components/form/`, se usa como `<x-form.input>`.
- `{{ $attributes }}` añade al `<input>` cualquier otro atributo que le pasemos (`maxlength`, `placeholder`…).

**La vista** (`resources/views/contact/create.blade.php`):

```blade
<x-layout title="Contacto">
    <h1>Contacto</h1>
    <p>¿Tienes una duda, una propuesta de actividad o quieres avisarnos de una incidencia? Escríbenos.</p>

    <form method="POST" action="{{ route('contact.store') }}" novalidate>
        @csrf

        <x-form.input name="name" label="Nombre" maxlength="100" />

        <x-form.input name="email" label="Correo electrónico" type="email" />

        <label for="subject">Asunto</label>
        <select id="subject" name="subject" @error('subject') aria-invalid="true" @enderror>
            <option value="">Elige un asunto…</option>
            @foreach ($subjects as $value => $label)
                <option value="{{ $value }}" @selected(old('subject') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('subject')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="message">Mensaje</label>
        <textarea id="message" name="message" rows="6"
            @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
        @error('message')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>
            <input type="checkbox" name="privacy" value="1" @checked(old('privacy'))
                @error('privacy') aria-invalid="true" @enderror>
            He leído y acepto la política de privacidad
        </label>
        @error('privacy')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <button>Enviar</button>
    </form>
</x-layout>
```

Compara los dos campos de texto, que ocupan una línea cada uno, con los del formulario de actividades. El componente solo sirve para `<input>`: el `<select>`, el `<textarea>` y la casilla siguen escritos a mano.

Aquí `@selected` usa `===` porque los valores son textos (`"propuesta"`), no números.

### 6.8. El menú

Añade a `partials/nav.blade.php` los enlaces a los dos formularios:

```blade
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
```

Antes, "Actividades" se marcaba con `activities.*`. Ahora eso incluiría también `activities.create` y se iluminarían dos enlaces a la vez, así que indicamos las rutas exactas.

### 6.9. Probar los formularios con tests

Rellenar un formulario a mano para cada caso (vacío, fecha pasada, categoría inventada…) es lento. Los tests lo hacen en milisegundos:

```bash
php artisan make:test ActivityFormTest --phpunit
php artisan make:test ContactFormTest --phpunit
```

Algunos ejemplos de `tests/Feature/ActivityFormTest.php`:

```php
use RefreshDatabase;

private User $demoUser;

private Category $category;

protected function setUp(): void
{
    parent::setUp();

    $this->demoUser = User::factory()->create(['email' => 'demo@activate.test']);
    $this->category = Category::factory()->create(['name' => 'Tecnología']);
}

/** Datos válidos; cada test cambia solo lo que quiere probar. */
private function validPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Taller de Git',
        'description' => 'Aprende a usar ramas, commits y pull requests.',
        'location' => 'Aula 101',
        'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        'capacity' => '20',
        'category_id' => (string) $this->category->id,
    ], $overrides);
}

public function test_empty_form_returns_errors_instead_of_a_sql_error(): void
{
    $this->from(route('activities.create'))
        ->post(route('activities.store'), [])
        ->assertRedirect(route('activities.create'))
        ->assertSessionHasErrors(['title', 'description', 'location', 'starts_at', 'capacity', 'category_id']);

    $this->assertDatabaseCount('activities', 0);
}

public function test_validation_messages_are_in_spanish(): void
{
    $this->post(route('activities.store'), $this->validPayload(['title' => '']))
        ->assertSessionHasErrors(['title' => 'El campo título es obligatorio.']);
}

public function test_injected_user_id_is_ignored(): void
{
    $otherUser = User::factory()->create();

    $this->post(route('activities.store'), $this->validPayload([
        'user_id' => $otherUser->id,
    ]));

    $this->assertSame($this->demoUser->id, Activity::sole()->user_id);
}
```

- `$this->post(ruta, datos)` envía el formulario. En los tests no hace falta el token CSRF: Laravel no lo comprueba al ejecutar tests.
- `from(...)` indica desde qué página "venimos", para comprobar que al fallar nos devuelve ahí.
- `assertSessionHasErrors([...])` comprueba qué campos fallaron y, si se indica, con qué mensaje.
- `assertDatabaseCount('activities', 0)` confirma que no se guardó nada.
- `Activity::sole()` devuelve la única actividad que hay (y falla si hay cero o más de una).

En el repositorio tienes los dos archivos completos: también comprueban la fecha pasada, la categoría inexistente, que el formulario conserva lo escrito tras un error, el asunto no permitido o la casilla de privacidad sin marcar.

```bash
php artisan test
```

### ✅ Comprueba la sesión 6

```bash
php artisan migrate:fresh --seed
php artisan serve
```

- El menú tiene los enlaces **Nueva actividad** y **Contacto**, y solo se marca el de la página actual.
- `/activities/create` muestra el formulario con las categorías en el desplegable (no da 404).
- Si envías el formulario **vacío**, vuelves a él con un error en castellano bajo cada campo y los campos marcados en rojo.
- Si pones una fecha pasada, ves "La actividad tiene que programarse en el futuro.", y lo que habías escrito sigue ahí.
- Con datos correctos, llegas a la página de la nueva actividad con el mensaje verde "Actividad publicada.". Si recargas (F5), el mensaje desaparece y la actividad **no** se duplica.
- En `/contact`, si no marcas la casilla de privacidad ves "Debes aceptar la política de privacidad.". Al enviarlo bien, el mensaje aparece en la tabla `contact_messages` (míralo en HeidiSQL o phpMyAdmin).
- `php artisan test` pasa en verde.
- **Experimento:** quita `@csrf` del formulario de contacto y envíalo: verás el error **419 Page Expired**. Vuelve a ponerlo.

Compara con el resultado final: `git diff sesion-05 sesion-06`.

---

## 7. Chuleta de comandos

```bash
# Servidor
php artisan serve                       # http://localhost:8000

# Generadores
php artisan make:controller NombreController [--invokable]
php artisan make:model Nombre -m        # modelo + migración
php artisan make:migration create_x_table
php artisan make:factory NombreFactory --model=Nombre
php artisan make:seeder NombreSeeder
php artisan make:test NombreTest --phpunit

# Base de datos
php artisan db:show                     # conexión, versión de MySQL y tablas
php artisan db                          # abre la consola de MySQL con los datos del .env
php artisan migrate
php artisan migrate:status
php artisan migrate:rollback
php artisan migrate:fresh --seed        # ⚠ borra todo y recrea + datos
php artisan db:seed
php artisan tinker

# Información y depuración
php artisan route:list --except-vendor
php artisan optimize:clear              # limpia cachés (config, rutas, vistas)

# Idiomas (paquete laravel-lang/common)
php artisan lang:add es                 # añade las traducciones al castellano
php artisan lang:update                 # actualiza las traducciones instaladas

# Tests
php artisan test
```

---

## 8. Problemas frecuentes

| Síntoma | Causa probable / solución |
|---------|---------------------------|
| `Route [xxx] not defined` | El nombre de la ruta no coincide con el de `->name()`. Revisa `php artisan route:list`. |
| `Undefined variable $activities` en la vista | No la pasaste desde el controlador (`compact(...)` o array de `view()`). |
| `Cannot access offset of type string on ...` / `Attempt to read property on array` | Mezclas sintaxis de array (`$a['title']`) y de objeto (`$a->title`). Desde la sesión 4 se usa `->`. |
| `Add [campo] to fillable property...` (`MassAssignmentException`) | Intentas `create()` con un campo que no está en `#[Fillable]`. |
| `Field 'user_id' doesn't have a default value` (en los tests: `NOT NULL constraint failed: activities.user_id`) | Creas una actividad sin organizador. Asigna `user_id` a mano (ver seeder de la sesión 4). |
| `LazyLoadingViolationException` | Accedes a una relación que no cargaste con `with()`/`load()`. Añádela. |
| `Call to undefined method ...::factory()` | Falta `use HasFactory;` en el modelo. |
| Las fechas salen en inglés | Pon `APP_LOCALE=es` en `.env` y reinicia el servidor. |
| `Base table or view not found: 1146 Table 'activate.xxx' doesn't exist` | No has ejecutado las migraciones: `php artisan migrate`. |
| `SQLSTATE[HY000] [2002] Connection refused` / `No se puede establecer una conexión...` | MySQL no está arrancado. En Laragon pulsa **Start All**; con DBngin, *Start*; en Linux, `sudo systemctl start mysql`. Revisa también `DB_HOST` y `DB_PORT`. |
| `SQLSTATE[HY000] [1049] Unknown database 'activate'` | La base de datos no existe. Créala (ver [1.4](#14-crear-la-base-de-datos)) o ejecuta `php artisan migrate` y responde `yes`. |
| `SQLSTATE[HY000] [1045] Access denied for user ...` | Usuario o contraseña incorrectos en `DB_USERNAME` / `DB_PASSWORD`. |
| `could not find driver` | Falta la extensión `pdo_mysql` (o `pdo_sqlite` al pasar los tests). Actívala en el `php.ini`. |
| Las tablas no cambian en HeidiSQL/phpMyAdmin | Pulsa *Actualizar* (F5): no se refrescan solas. |
| `419 Page Expired` al enviar un formulario | Falta `@csrf` dentro del `<form>`, o la sesión caducó: recarga la página del formulario. |
| `/activities/create` da 404 | La ruta `/activities/{activity}` está antes que `/activities/create`. Pon `create` primero (ver 6.2). |
| `The POST method is not supported for route ...` | El `action` del formulario apunta a una ruta que solo acepta `GET`. Revisa `route('...store')` y que exista la ruta `Route::post`. |
| El formulario aparece vacío después de un error | Falta `value="{{ old('campo') }}"` (o `{{ old('campo') }}` dentro del `<textarea>`). |
| Los errores de validación salen en inglés | Instala las traducciones (`composer require laravel-lang/common --dev` y `php artisan lang:add es`) y comprueba `APP_LOCALE=es`. |
| Un campo se valida pero no se guarda | No está en el `#[Fillable]` del modelo, o lo quitaste del array antes de `create()`. |
| `404` al publicar una actividad | No existe el usuario `demo@activate.test`: ejecuta `php artisan migrate:fresh --seed`. |
| Un cambio en `.env` o en rutas no se aplica | `php artisan optimize:clear` y reinicia `php artisan serve`. |

---

## 9. Glosario

- **Ruta**: asociación entre una URL + método HTTP y el código que la atiende.
- **Controlador**: clase que recibe la petición, obtiene los datos y devuelve una respuesta (normalmente una vista).
- **Vista / Blade**: plantilla que genera el HTML.
- **Componente Blade**: trozo de vista reutilizable que se usa como una etiqueta (`<x-layout>`, `<x-activity-card>`).
- **Partial**: vista que se incluye dentro de otra con `@include`.
- **Migración**: código que crea o modifica tablas.
- **Modelo (Eloquent)**: clase que representa una tabla y permite consultarla con PHP.
- **ORM**: *Object-Relational Mapping*; trabajar con filas de la BD como si fueran objetos.
- **Route Model Binding**: Laravel convierte el parámetro de la URL en el modelo correspondiente (o 404).
- **Asignación masiva / fillable**: rellenar varios campos a la vez; `fillable` limita cuáles se permiten.
- **Cast**: conversión automática de una columna a un tipo PHP (p. ej. fecha → Carbon).
- **Seeder**: clase que inserta datos iniciales.
- **Factory**: generador de modelos con datos falsos.
- **Relación**: `hasMany` (1:N), `belongsTo` (N:1), `belongsToMany` (N:M).
- **Tabla pivote**: tabla intermedia de una relación N:M (`activity_user`).
- **N+1**: hacer una consulta extra por cada elemento de una lista.
- **Eager loading**: cargar las relaciones por adelantado con `with()` / `load()`.
- **CSRF**: ataque en el que otra web envía un formulario a tu aplicación en nombre de un usuario. `@csrf` lo impide.
- **Validación**: comprobar en el servidor que los datos recibidos cumplen unas reglas antes de usarlos.
- **Old input**: los datos que envió el usuario, que Laravel guarda para volver a rellenar el formulario si hay errores (`old()`).
- **Mensaje flash**: dato guardado en la sesión que solo dura hasta la siguiente petición (`->with(...)`, `session(...)`).
- **POST/Redirect/GET**: después de procesar un `POST`, redirigir a una página `GET` para que recargar no reenvíe el formulario.

---

📚 Para seguir aprendiendo: [documentación oficial de Laravel](https://laravel.com/docs) · [Laravel Learn](https://laravel.com/learn) · [Laracasts](https://laracasts.com).
