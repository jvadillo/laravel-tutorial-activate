# Actívate · Tutorial de Laravel paso a paso

**Actívate** es una aplicación web para consultar las actividades de un centro educativo (talleres, charlas, excursiones, deporte…), ver quién las organiza y quién se ha apuntado.

Este README es un **tutorial guiado** para que alguien que **nunca ha usado Laravel** construya la aplicación desde cero y llegue al mismo resultado que el último tag del repositorio (`sesion-12`).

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
7. [Sesión 7 → tag `sesion-07`: CRUD completo](#7-sesión-7--tag-sesion-07-crud-completo)
8. [Sesión 8 → tag `sesion-08`: autenticación](#8-sesión-8--tag-sesion-08-autenticación)
9. [Sesión 9 → tag `sesion-09`: autorización y middleware](#9-sesión-9--tag-sesion-09-autorización-y-middleware)
10. [Sesión 12 → tag `sesion-12`: API REST](#10-sesión-12--tag-sesion-12-api-rest)

Anexos:

- A. [Chuleta de comandos](#a-chuleta-de-comandos)
- B. [Problemas frecuentes](#b-problemas-frecuentes)
- C. [Glosario](#c-glosario)

---

## 0. Cómo usar este repositorio y sus tags

Cada **tag** de Git es una "foto" del proyecto al final de una sesión:

| Tag         | Qué se ha conseguido |
|-------------|----------------------|
| `sesion-03` | Web navegable con rutas, controladores, layout, componentes Blade. Los datos están **escritos a mano** en arrays PHP. |
| `sesion-04` | Los datos pasan a una **base de datos** (migraciones + modelos Eloquent + seeder). |
| `sesion-05` | **Relaciones** entre modelos (categoría, organizador, asistentes), **factories**, datos falsos masivos, paginación y página de perfil de usuario. |
| `sesion-06` | **Formularios** para publicar actividades y para contactar: **CSRF**, **validación** con mensajes en castellano, `old()`, `@error`, **mensajes flash**, un componente de formulario y tests de formularios. |
| `sesion-07` | **CRUD completo**: editar y borrar, `Route::resource`, formulario compartido, **Form Requests** y gestión de los mensajes de contacto. |
| `sesion-08` | **Autenticación**: registro, login y logout hechos a mano, middleware `auth` y `guest`, actividades del usuario de la sesión y página «Mi perfil». |
| `sesion-09` | **Autorización**: `ActivityPolicy` (solo quien organiza edita y borra), rol `is_admin`, middleware `admin`, zona `/admin` con mensajes y CRUD de categorías. |
| `sesion-12` | **API REST** de solo lectura en `/api/v1`: actividades y categorías en JSON con **API Resources**, filtros, paginación y `api.http`. (Las sesiones 10 y 11 aún no están en el repositorio.) |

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

Si ves los datos de la conexión (MySQL, base de datos `activate`…), todo está listo. Si da error, mira la tabla de [problemas frecuentes](#b-problemas-frecuentes).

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
| `routes/api.php`            | Las URLs de la API (empiezan por `/api`, sesión 12). |
| `app/Http/Controllers/`     | Los controladores. |
| `app/Http/Requests/`        | Las *Form Requests*: validación y autorización de formularios (sesión 7). |
| `app/Http/Middleware/`      | Los middleware propios (sesión 9). |
| `app/Http/Resources/`       | Los *API Resources*: modelo → JSON (sesión 12). |
| `app/Policies/`             | Las *policies*: quién puede hacer qué con cada modelo (sesión 9). |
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

> 💡 **Extra:** cuando varias rutas comparten controlador, prefijo y nombre, se pueden agrupar:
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

## 7. Sesión 7 → tag `sesion-07`: CRUD completo

**Objetivo:** completar el **CRUD** (*Create, Read, Update, Delete*) de actividades: **editar** y **borrar**. Por el camino:

- Enviar PUT, PATCH y DELETE desde un formulario HTML (***method spoofing***).
- Declarar las 7 rutas de un recurso con **una sola línea**: `Route::resource`.
- Usar **un mismo formulario** para crear y para editar.
- Sacar la validación del controlador a una ***Form Request***.
- Practicar todo con un segundo recurso: la gestión de los **mensajes de contacto**.

### 7.1. Las 7 acciones de un recurso

Un **recurso** es cada «cosa» que gestiona la aplicación: actividades, categorías, mensajes… Laravel propone una **convención**: 7 acciones, 7 nombres, 7 URLs.

| Verbo | URI | Acción | Nombre | Para qué | |
|-------|-----|--------|--------|----------|---|
| GET | `/activities` | `index` | `activities.index` | Listado | ✅ |
| GET | `/activities/create` | `create` | `activities.create` | **Mostrar** el formulario de alta | ✅ |
| POST | `/activities` | `store` | `activities.store` | **Recibir** el alta y guardarla | ✅ |
| GET | `/activities/{activity}` | `show` | `activities.show` | Detalle | ✅ |
| GET | `/activities/{activity}/edit` | `edit` | `activities.edit` | **Mostrar** el formulario de edición | 🆕 |
| PUT/PATCH | `/activities/{activity}` | `update` | `activities.update` | **Recibir** la edición y guardarla | 🆕 |
| DELETE | `/activities/{activity}` | `destroy` | `activities.destroy` | Borrar | 🆕 |

Fíjate en que **tres acciones comparten la URL** `/activities/5`. Lo que las distingue es el **verbo HTTP**: la URL dice **sobre qué** actuamos y el verbo **qué** hacemos. Es la idea de **REST**.

- `PUT` = **sustituye** el recurso entero (lo usaremos con el formulario completo).
- `PATCH` = **modifica algunos campos** (lo usaremos para «marcar como leído»).
- Laravel envía los dos a `update()`.

### 7.2. *Method spoofing*: PUT y DELETE desde HTML

Un formulario HTML **solo sabe enviar GET y POST**. Para los otros verbos, Laravel usa un truco: enviamos un **POST** con un campo oculto `_method` que dice cuál es el verbo de verdad.

```blade
<form method="POST" action="{{ route('activities.destroy', $activity) }}">
    @csrf
    @method('DELETE')   {{-- genera <input type="hidden" name="_method" value="DELETE"> --}}
    <button>Borrar</button>
</form>
```

1. El navegador envía `POST /activities/5` con `_method=DELETE`.
2. Laravel ve el campo `_method` y trata la petición **como si fuera DELETE**.
3. El *router* busca la ruta `DELETE /activities/{activity}` → `destroy()`.

> ⚠️ Para el navegador sigue siendo un POST: **`@csrf` sigue siendo obligatorio** (sin él → 419).
>
> ❓ **¿Y un simple enlace `<a href="/activities/5/delete">`?** ¡No! Un enlace es un **GET**, y **un GET nunca modifica datos**: los buscadores, las previsualizaciones de enlaces o un `<img src="…">` malicioso podrían dispararlo sin que nadie pulse nada.

### 7.3. Las inscripciones se borran con la actividad

Al borrar una actividad, ¿qué pasa con sus filas en `activity_user`? En la sesión 5 la clave foránea `activity_id` se creó con `restrictOnDelete()`: MySQL **impediría** borrar cualquier actividad con inscritos (`SQLSTATE[23000]: Integrity constraint violation`). Queremos `cascadeOnDelete()`: al borrar la actividad, se borran sus inscripciones.

Una migración que ya se ha ejecutado (y que tienen tus compañeros) **no se edita**: se crea **otra** que haga el cambio.

```bash
php artisan make:migration change_activity_foreign_key_on_activity_user_table
```

```php
public function up(): void
{
    Schema::table('activity_user', function (Blueprint $table) {
        $table->dropForeign(['activity_id']);   // quitamos la clave foránea antigua…
        $table->foreign('activity_id')->references('id')->on('activities')->cascadeOnDelete();   // …y la creamos de nuevo
    });
}

public function down(): void
{
    Schema::table('activity_user', function (Blueprint $table) {
        $table->dropForeign(['activity_id']);
        $table->foreign('activity_id')->references('id')->on('activities')->restrictOnDelete();
    });
}
```

- `Schema::table` (y no `Schema::create`) **modifica** una tabla que ya existe.
- `down()` deshace exactamente lo que hizo `up()`, para que `migrate:rollback` funcione.

```bash
php artisan migrate
```

### 7.4. `edit()`, `update()` y `destroy()`

En `ActivityController`:

```php
public function edit(Activity $activity): View
{
    return view('activities.edit', [
        'activity' => $activity,
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function update(Request $request, Activity $activity): RedirectResponse
{
    $validated = $request->validate([
        // las mismas reglas que en store()… 🤔 (lo arreglamos en 7.8)
    ]);

    $activity->update($validated);

    return redirect()->route('activities.show', $activity)
        ->with('success', 'Actividad actualizada.');
}

public function destroy(Activity $activity): RedirectResponse
{
    // Las inscripciones se borran solas: cascadeOnDelete en activity_user
    $activity->delete();

    return redirect()->route('activities.index')
        ->with('success', 'Actividad eliminada.');
}
```

- `edit()` es como `create()`, pero además pasa **la actividad** que vamos a editar. La trae el *binding* a partir de `{activity}`.
- `update()` recibe **dos cosas**: los datos del formulario (`$request`) y la actividad de la URL (`$activity`).
- `$activity->update($validated)` hace un `UPDATE` **solo** de los campos validados.
- `destroy()` redirige al **listado**: el detalle ya no existe.

### 7.5. Un formulario, dos usos: `_form.blade.php`

El formulario de **editar** es casi igual que el de **crear**:

| | Crear | Editar |
|---|---|---|
| `action` | `route('activities.store')` | `route('activities.update', $activity)` |
| Método | `POST` | `POST` + `@method('PUT')` |
| Valores iniciales | Vacíos | Los de la actividad |
| Botón | «Publicar» | «Guardar cambios» |
| **Los campos** | **Iguales** | **Iguales** |

Sacamos los campos a una vista parcial, **`resources/views/activities/_form.blade.php`** (el guion bajo indica que no es una página completa, sino un trozo que se incluye en otras). El reto es que **el mismo** `_form` funcione tanto si hay una actividad que editar como si no.

**La clave: `old()` con dos argumentos.** `old('title', $activity->title)` usa el valor antiguo si la validación falló y, si no, el segundo argumento:

| Situación | `old('title')` | `$activity->title` | El campo muestra |
|-----------|----------------|--------------------|------------------|
| Editar, primera vez | `null` | `"Taller de Git"` | Taller de Git |
| Editar, falla la validación | `"Tal"` | `"Taller de Git"` | Tal (lo que escribió) |
| Crear, primera vez | `null` | `null` | (vacío) |
| Crear, falla la validación | `"Tal"` | `null` | Tal |

**El truco para crear:** `create()` pasa una actividad **nueva y vacía**, sin guardar. Así `$activity` existe siempre en `_form` y, al crear, sus campos valen `null`:

```php
public function create(): View
{
    return view('activities.create', [
        'activity' => new Activity,   // actividad vacía y sin guardar
        'categories' => Category::orderBy('name')->get(),
    ]);
}
```

Crea `resources/views/activities/_form.blade.php`:

```blade
@csrf

<label for="title">Título</label>
<input id="title" name="title" value="{{ old('title', $activity->title) }}"
    @error('title') aria-invalid="true" @enderror>
@error('title')
    <small class="field-error">{{ $message }}</small>
@enderror

<label for="description">Descripción</label>
<textarea id="description" name="description" rows="4"
    @error('description') aria-invalid="true" @enderror>{{ old('description', $activity->description) }}</textarea>
@error('description')
    <small class="field-error">{{ $message }}</small>
@enderror

<label for="location">Lugar</label>
<input id="location" name="location" value="{{ old('location', $activity->location) }}"
    @error('location') aria-invalid="true" @enderror>
@error('location')
    <small class="field-error">{{ $message }}</small>
@enderror

<div class="grid">
    <div>
        <label for="starts_at">Fecha</label>
        <input type="datetime-local" id="starts_at" name="starts_at"
            value="{{ old('starts_at', $activity->starts_at?->format('Y-m-d\TH:i')) }}"
            @error('starts_at') aria-invalid="true" @enderror>
        @error('starts_at')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="capacity">Plazas</label>
        <input type="number" id="capacity" name="capacity" min="1" max="500"
            value="{{ old('capacity', $activity->capacity) }}"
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
        <option value="{{ $category->id }}" @selected(old('category_id', $activity->category_id) == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id')
    <small class="field-error">{{ $message }}</small>
@enderror
```

**La fecha** necesita un cuidado especial:

- `starts_at` es una fecha Carbon (*cast*, sesión 4) que se escribe `2026-12-02 16:00:00`, pero `<input type="datetime-local">` **solo acepta** `2026-12-02T16:00`. Por eso `format('Y-m-d\TH:i')`: fecha, una `T` literal (la `\` evita que se interprete como formato) y hora.
- `?->` (operador *nullsafe*): en una actividad **nueva** `starts_at` es `null` y `->format()` daría el error *«Call to a member function format() on null»*. `?->` devuelve `null` sin llamar a `format()`.

`@include` comparte con el parcial **todas las variables** de la vista que lo incluye (`$activity`, `$categories`, `$errors`…). Las dos páginas quedan así:

**`activities/create.blade.php`**

```blade
<x-layout title="Nueva actividad">
    <h1>Nueva actividad</h1>

    <form method="POST" action="{{ route('activities.store') }}" novalidate>
        @include('activities._form')

        <button type="submit">Publicar</button>
    </form>
</x-layout>
```

**`activities/edit.blade.php`** (nueva)

```blade
<x-layout :title="'Editar: ' . $activity->title">
    <p><a href="{{ route('activities.show', $activity) }}">← Volver a la actividad</a></p>

    <h1>Editar actividad</h1>

    <form method="POST" action="{{ route('activities.update', $activity) }}" novalidate>
        @method('PUT')
        @include('activities._form')

        <button type="submit">Guardar cambios</button>
    </form>
</x-layout>
```

### 7.6. Botones Editar y Borrar en el detalle

En `activities/show.blade.php`, después del `</article>`:

```blade
<div class="actions">
    {{-- Editar es un enlace: solo MUESTRA un formulario (GET) --}}
    <a href="{{ route('activities.edit', $activity) }}" role="button" class="secondary">Editar</a>

    {{-- Borrar MODIFICA datos: formulario con @csrf y @method('DELETE'), nunca un enlace --}}
    <form method="POST" action="{{ route('activities.destroy', $activity) }}"
        onsubmit="return confirm('¿Seguro que quieres borrar esta actividad?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="contrast">Borrar</button>
    </form>
</div>
```

- `role="button"` hace que Pico.css pinte el enlace como un botón.
- `confirm()` muestra «Aceptar / Cancelar» con JavaScript. Si se cancela, `return false` **detiene el envío**. Es **comodidad, no seguridad**: cualquiera puede enviar el formulario sin pasar por ella.

⭐ **Extra:** un enlace *Editar* en cada tarjeta del listado. El componente `<x-activity-card>` tiene un `{{ $slot }}`, así que en `activities/index.blade.php`:

```blade
<x-activity-card :activity="$activity">
    <footer><a href="{{ route('activities.edit', $activity) }}">Editar</a></footer>
</x-activity-card>
```

Estilos para alinear los botones (al final de `public/css/app.css`):

```css
/* Botones Editar / Borrar en el detalle (sesión 7) */
.actions {
    display: flex;
    gap: var(--pico-spacing);
    align-items: center;
    margin-bottom: var(--pico-spacing);
}

.actions form {
    margin: 0;
}

.actions button,
.actions [role="button"] {
    margin: 0;
}
```

### 7.7. `Route::resource`: 7 rutas en una línea

En `routes/web.php`, **sustituye** las rutas sueltas de actividades (`index`, `create`, `store`, `show`) por:

```php
Route::resource('activities', ActivityController::class);
```

- Crea las **7 rutas** con los **mismos nombres** de siempre: `route('activities.show', …)` sigue funcionando.
- El parámetro va **en singular**: `{activity}` → `Activity $activity` en el controlador (*binding*).
- Pone `/create` **antes** que `/{activity}`: ya no hay que preocuparse del orden.

Compruébalo:

```bash
php artisan route:list --name=activities
```

Si un recurso **no necesita** las 7 acciones, se limitan:

```php
Route::resource('photos', PhotoController::class)->only(['index', 'show']);   // solo estas
Route::resource('photos', PhotoController::class)->except(['destroy']);       // todas menos esta
```

Para un recurso nuevo, Artisan genera el controlador con los 7 métodos vacíos y el modelo ya tipado:

```bash
php artisan make:controller PhotoController --resource --model=Photo
```

### 7.8. *Form Requests*: validar sin repetir reglas

Ahora `store()` y `update()` tienen **las mismas reglas copiadas**. Problemas:

- 📋 **Código duplicado**: si el título pasa a `max:150`, ¿te acordarás de cambiarlo en los dos sitios?
- 🧱 **Controlador sobrecargado**: la mitad de cada método son reglas, no lo que hace la acción.

La solución es llevar la validación a **su propia clase**, una ***Form Request***:

```bash
php artisan make:request StoreActivityRequest
# → app/Http/Requests/StoreActivityRequest.php
```

```php
<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    /**
     * ¿Puede este usuario hacer esta petición? De momento, todo el mundo (sesión 9).
     */
    public function authorize(): bool
    {
        return true;   // ⚠️ make:request genera "return false" → todo daría 403
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:120'],
            'starts_at' => ['required', 'date', 'after:now'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'starts_at.after' => 'La actividad tiene que programarse en el futuro.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descripción',
            'location' => 'lugar',
            'starts_at' => 'fecha de inicio',
            'capacity' => 'plazas',
            'category_id' => 'categoría',
        ];
    }
}
```

- **`authorize()`**: ¿puede **este usuario** hacer esto? De momento, todo el mundo: `true`.
- **`rules()`**: las **mismas reglas** que pasábamos a `validate()`.
- **`messages()`** y **`attributes()`** (opcionales): lo que antes iba en el 2.º y 3.er argumento de `validate()`.

Para editar, **heredamos** (POO pura: heredar y redefinir solo lo que cambia):

```bash
php artisan make:request UpdateActivityRequest
```

```php
<?php

namespace App\Http\Requests;

class UpdateActivityRequest extends StoreActivityRequest
{
    // De momento, idéntica: hereda authorize(), rules(), messages() y attributes().
}
```

> ❓ **Si es idéntica, ¿para qué otra clase?** Porque crear y editar **van a dejar de ser iguales**: en la sesión 9, solo quien organiza la actividad podrá editarla (`authorize()`). Con dos clases, cada cambio va a su sitio.

**El controlador, limpio.** Solo cambia el **tipo del parámetro**:

```php
use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;

public function store(StoreActivityRequest $request): RedirectResponse
{
    // ⚠️ Provisional: hasta la sesión 8 (autenticación) organiza el usuario demo
    $organizer = User::where('email', 'demo@activate.test')->firstOrFail();

    $activity = $organizer->organizedActivities()->create($request->validated());

    return redirect()->route('activities.show', $activity)
        ->with('success', 'Actividad publicada.');
}

public function update(UpdateActivityRequest $request, Activity $activity): RedirectResponse
{
    $activity->update($request->validated());

    return redirect()->route('activities.show', $activity)
        ->with('success', 'Actividad actualizada.');
}
```

**¿Quién valida, si nadie llama a `rules()`?** Laravel, al ver el tipo del parámetro:

```
Se envía el formulario
   → Laravel ve el tipo StoreActivityRequest y crea el objeto
   → ¿authorize()?  false → 403 Forbidden
   → ¿cumple rules()?  no → vuelve al formulario con errores y old()
   → sí → ahora sí se ejecuta store($request)
```

- `$request->validated()` devuelve los campos validados (lo mismo que devolvía `validate()`).
- Una *Form Request* **es** un `Request` (lo hereda): `$request->input()`, `$request->query()`… siguen funcionando.
- Las vistas (`@error`, `old()`) **no cambian**.

### 7.9. Reto: gestión de los mensajes de contacto

Una sección **`/contact-messages`** para leer los mensajes del formulario de contacto, con **`Route::resource`** limitado a 4 acciones:

1. **Listado** (`index`) paginado, del más reciente al más antiguo, con el aviso **«Tienes 3 mensajes sin leer»** y un filtro *Solo no leídos* (`?unread=1`).
2. **Detalle** (`show`).
3. **Marcar como leído / no leído** (`update`): un botón que envía **PATCH** y guarda la fecha en una columna nueva `read_at`.
4. **Borrar** (`destroy`) con confirmación.

**Migración nueva** para añadir la columna (de nuevo: no se edita la migración que creó la tabla):

```bash
php artisan make:migration add_read_at_to_contact_messages_table
```

```php
public function up(): void
{
    Schema::table('contact_messages', function (Blueprint $table) {
        $table->timestamp('read_at')->nullable()->after('message');   // null = sin leer
    });
}

public function down(): void
{
    Schema::table('contact_messages', function (Blueprint $table) {
        $table->dropColumn('read_at');
    });
}
```

**Modelo** `ContactMessage`: *cast* a fecha, un ***scope*** para los no leídos y un método de ayuda. Añade también `HasFactory` (crearemos una *factory* para el seeder y los tests):

```php
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * read_at está en Fillable porque su valor lo construimos nosotros (now() o null),
 * nunca viene directamente de lo que envía el usuario.
 */
#[Fillable(['name', 'email', 'subject', 'message', 'read_at'])]
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    public const SUBJECTS = [ /* … igual que antes … */ ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Mensajes sin leer: ContactMessage::unread()->count().
     */
    #[Scope]
    protected function unread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
```

> Un ***query scope*** es un trozo de consulta con nombre. Con el atributo `#[Scope]`, el método protegido `unread()` se usa como si fuera parte de la consulta: `ContactMessage::unread()->count()` equivale a `ContactMessage::whereNull('read_at')->count()`. (En tutoriales anteriores a Laravel 12 verás `public function scopeUnread($query)`; funciona igual.)

**Factory** (`php artisan make:factory ContactMessageFactory --model=ContactMessage`):

```php
public function definition(): array
{
    return [
        'name' => fake()->name(),
        'email' => fake()->safeEmail(),
        'subject' => fake()->randomElement(array_keys(ContactMessage::SUBJECTS)),
        'message' => fake()->paragraph(),
        'read_at' => null,
    ];
}

/**
 * State: mensaje ya leído.
 */
public function read(): static
{
    return $this->state(fn () => [
        'read_at' => fake()->dateTimeBetween('-1 week'),
    ]);
}
```

Y al final del `run()` de `DatabaseSeeder` (con `use App\Models\ContactMessage;`):

```php
// 7. Mensajes de contacto, unos leídos y otros no (sesión 7)
ContactMessage::factory(5)->create();
ContactMessage::factory(3)->read()->create();
```

**Rutas**:

```php
use App\Http\Controllers\ContactMessageController;

Route::resource('contact-messages', ContactMessageController::class)
    ->only(['index', 'show', 'update', 'destroy']);
```

`route:list --name=contact-messages` muestra **5 rutas para 4 acciones** (PUT y PATCH van ambas a `update`).

> ⚠️ **La trampa del nombre del parámetro.** `route:list` muestra `contact-messages/{contact_message}`: el parámetro va en singular y con guion bajo. Para que funcione el *binding*, la variable del controlador **debe llamarse `$contactMessage`** (Laravel traduce *snake_case* ↔ *camelCase*). Si la llamas `$message`, no hay *binding*: llega un modelo **vacío**, sin id, y nada funciona.

**Controlador** (`php artisan make:controller ContactMessageController --resource --model=ContactMessage`, y borra los métodos que no se usan):

```php
<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = ContactMessage::query()
            ->when($request->boolean('unread'), fn ($query) => $query->unread())
            ->latest()                // ORDER BY created_at DESC
            ->paginate(15)
            ->withQueryString();      // mantiene ?unread=1 al cambiar de página

        return view('contact-messages.index', [
            'messages' => $messages,
            'unreadCount' => ContactMessage::unread()->count(),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        return view('contact-messages.show', ['message' => $contactMessage]);
    }

    /**
     * Conmutador leído ↔ no leído (PATCH: solo cambia un campo).
     */
    public function update(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->update([
            'read_at' => $contactMessage->isRead() ? null : now(),
        ]);

        return back()->with('success', 'Mensaje actualizado.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()->route('contact-messages.index')
            ->with('success', 'Mensaje eliminado.');
    }
}
```

- `when($condición, $callback)` ejecuta el *callback* **solo si la condición es verdadera**. Sustituye a un `if ($request->boolean('unread')) { $query->unread(); }`.
- `$request->boolean('unread')` convierte `"1"`, `"true"`, `"on"`… en `true`.
- `back()` redirige a la página desde la que se envió el formulario.

**Vistas.** `resources/views/contact-messages/index.blade.php`:

```blade
<x-layout title="Mensajes de contacto">
    <h1>Mensajes de contacto</h1>

    <p>
        @if ($unreadCount === 0)
            No tienes mensajes sin leer. 🎉
        @else
            Tienes <strong>{{ $unreadCount }}</strong> {{ $unreadCount === 1 ? 'mensaje' : 'mensajes' }} sin leer.
        @endif
    </p>

    <p>
        @if (request()->boolean('unread'))
            <a href="{{ route('contact-messages.index') }}">Ver todos</a>
        @else
            <a href="{{ route('contact-messages.index', ['unread' => 1]) }}">Solo no leídos</a>
        @endif
    </p>

    @if ($messages->isEmpty())
        <p>No hay mensajes.</p>
    @else
        <table>
            <thead>
                <tr><th>De</th><th>Asunto</th><th>Recibido</th><th>Estado</th></tr>
            </thead>
            <tbody>
                @foreach ($messages as $message)
                    <tr @class(['unread' => ! $message->isRead()])>
                        <td><a href="{{ route('contact-messages.show', $message) }}">{{ $message->name }}</a></td>
                        <td>{{ \App\Models\ContactMessage::SUBJECTS[$message->subject] ?? $message->subject }}</td>
                        <td>{{ $message->created_at->diffForHumans() }}</td>
                        <td>
                            @if ($message->isRead())
                                Leído {{ $message->read_at->diffForHumans() }}
                            @else
                                Sin leer
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $messages->links() }}
    @endif
</x-layout>
```

> `@class([...])` escribe el atributo `class` con las clases cuya condición sea verdadera. Añade en `app.css`: `.unread { font-weight: bold; }`.

`resources/views/contact-messages/show.blade.php`:

```blade
<x-layout :title="'Mensaje de ' . $message->name">
    <p><a href="{{ route('contact-messages.index') }}">← Volver a los mensajes</a></p>

    <h1>Mensaje de {{ $message->name }}</h1>

    <article>
        <ul>
            <li><strong>Correo:</strong> <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></li>
            <li><strong>Asunto:</strong> {{ \App\Models\ContactMessage::SUBJECTS[$message->subject] ?? $message->subject }}</li>
            <li><strong>Recibido:</strong> {{ $message->created_at->translatedFormat('j \d\e F \d\e Y, H:i') }}</li>
            <li>
                <strong>Estado:</strong>
                @if ($message->isRead())
                    Leído {{ $message->read_at->diffForHumans() }}
                @else
                    Sin leer
                @endif
            </li>
        </ul>

        <p style="white-space: pre-line">{{ $message->message }}</p>
    </article>

    <div class="actions">
        {{-- PATCH: solo cambiamos un campo (read_at) --}}
        <form method="POST" action="{{ route('contact-messages.update', $message) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $message->isRead() ? 'Marcar como no leído' : 'Marcar como leído' }}
            </button>
        </form>

        <form method="POST" action="{{ route('contact-messages.destroy', $message) }}"
            onsubmit="return confirm('¿Seguro que quieres borrar este mensaje?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="contrast">Borrar</button>
        </form>
    </div>
</x-layout>
```

Por último, un enlace **Mensajes** en el menú (`request()->routeIs('contact-messages.*')`) y:

```bash
php artisan migrate:fresh --seed
```

> ⚠️ De momento **cualquiera** puede editar o borrar cualquier actividad y leer los mensajes. Lo arreglamos en las sesiones 8 (login) y 9 (autorización).

### 7.10. Tests

`tests/Feature/ActivityCrudTest.php` y `tests/Feature/ContactMessageManagementTest.php` usan los verbos nuevos:

```php
$this->put(route('activities.update', $activity), $datos);     // como un formulario con @method('PUT')
$this->delete(route('activities.destroy', $activity));
$this->patch(route('contact-messages.update', $message));

$this->assertModelMissing($activity);   // ya no está en la BD
```

```bash
php artisan test
```

### ✅ Comprueba la sesión 7

- `php artisan route:list --name=activities` → 7 acciones; `--name=contact-messages` → 4 acciones (5 rutas).
- Edita una actividad: el formulario aparece **relleno**, incluida la fecha y la categoría.
- Edita poniendo un título de 3 letras: vuelve con el error y **conserva lo escrito**.
- Guarda sin cambiar nada: *«Actividad actualizada.»*
- Pulsa *Borrar* y **cancela** el `confirm()`: no pasa nada. Bórrala de verdad: vuelves al listado con *«Actividad eliminada.»* y sus inscripciones desaparecen de `activity_user`.
- **Experimentos** (provoca los errores típicos y vuelve a dejarlo bien):
  - Quita `@method('PUT')` de `edit.blade.php` → *The POST method is not supported for route activities/5*.
  - Quita el `?->` de la fecha y abre `/activities/create` → *Call to a member function format() on null*.
  - Pon `return false` en `authorize()` → **403 · This action is unauthorized**.
- `/contact-messages`: los no leídos en negrita; *Marcar como leído* muestra *«Leído hace 1 segundo»*.

Compara: `git diff sesion-06 sesion-07`.

---

## 8. Sesión 8 → tag `sesion-08`: autenticación

**Objetivo:** hasta ahora **cualquiera** puede crear, editar y borrar, y todas las actividades nuevas las «organiza» el usuario demo. En esta sesión añadimos **cuentas de verdad**: cada persona se registra, entra con su contraseña y lo que crea es suyo. Lo haremos **a mano**, sin *starter kits*, para entender cada pieza.

### 8.1. Autenticación ≠ autorización

| | Pregunta | Ejemplo en Actívate | Sesión |
|---|---|---|---|
| **Autenticación** | ¿**Quién** eres? | «Soy Ana, y lo demuestro con mi contraseña» | **8** |
| **Autorización** | ¿Qué **puedes** hacer? | «Ana solo puede editar **sus** actividades» | 9 |

### 8.2. Cómo funciona un login: la sesión

HTTP **no tiene memoria**: cada petición llega sola y el servidor no sabe que la anterior era tuya. La solución es la **sesión**:

1. Tras comprobar la contraseña, el servidor **apunta** en la sesión: «este navegador es el usuario 7».
2. Al navegador le da una **cookie** con el **identificador** de esa sesión (cifrado y `HttpOnly`: JavaScript no puede leerlo).
3. En cada petición, el navegador **devuelve la cookie** y el servidor busca la sesión.

```
Navegador                         Laravel                          Tabla sessions
   │  POST /login (email, password)  │                                   │
   │ ───────────────────────────────►│ ¿La contraseña coincide con       │
   │                                 │  el hash?  Sí                     │
   │                                 │ ─────────────────────────────────►│ sesión X → user_id = 7
   │ ◄─── Set-Cookie: sesión X ──────│                                   │
   │  GET /activities/create         │                                   │
   │  (Cookie: sesión X)             │                                   │
   │ ───────────────────────────────►│ ─────────────────────────────────►│ lee X → user_id = 7
   │ ◄─── 200 · formulario ──────────│                                   │
```

> 🧠 **«Iniciar sesión»** = guardar el **id del usuario** en la sesión. **«Cerrar sesión»** = borrarlo. Todo lo demás (formularios, validar, comprobar la contraseña) es preparación para llegar a ese momento.

En Actívate las sesiones se guardan **en la base de datos**, en la tabla `sessions` (`SESSION_DRIVER=database` en el `.env`; la tabla la crea la migración de `users` que trae Laravel). Ábrela en HeidiSQL: verás la columna `user_id` vacía (`NULL`) mientras navegas como invitado.

Si ya programaste un login en PHP «a mano», todo te sonará:

| PHP «a mano» | Laravel |
|---|---|
| `session_start()` | Ya lo hace Laravel en cada petición web |
| `password_hash($pass, PASSWORD_DEFAULT)` | El *cast* `'password' => 'hashed'` del modelo `User` |
| `$_SESSION['user_id'] = $usuario['id']` | `Auth::login($user)` |
| `SELECT … WHERE email = ?` + `password_verify()` + `$_SESSION[…]` | `Auth::attempt([...])` |
| `$_SESSION['user_id']` en cualquier página | `Auth::user()` · `$request->user()` |
| `if (!isset($_SESSION['user_id'])) header('Location: login.php')` | Middleware `auth` |
| `$_SESSION = []; session_destroy();` | `Auth::logout()` + `invalidate()` |

**El plan: 2 controladores, 5 rutas.** Como en la sesión 6, cada formulario va por parejas (GET muestra, POST recibe):

| Paso | Petición | Controlador | Nombre |
|---|---|---|---|
| ① Registro | `GET /register` | `RegisterController@create` | `register` |
| | `POST /register` | `RegisterController@store` | |
| ② Login | `GET /login` | `SessionController@create` | `login` |
| | `POST /login` | `SessionController@store` | |
| ② Logout | `POST /logout` | `SessionController@destroy` | `logout` |

> ¿Por qué `SessionController`? Porque hacer login es **crear** una sesión (`store`) y hacer logout es **destruirla** (`destroy`).

### 8.3. Paso 1 · Registro

```bash
php artisan make:controller Auth/RegisterController
```

La barra crea el controlador en una subcarpeta: `app/Http/Controllers/Auth/RegisterController.php`, con el *namespace* `App\Http\Controllers\Auth`.

**Rutas** (en `routes/web.php`; las agruparemos en 8.6):

```php
use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
```

Las dos tienen **la misma URL**: las distingue el **verbo**. Por eso el formulario puede usar `route('register')` como `action`.

**Vista** `resources/views/auth/register.blade.php`:

```blade
<x-layout title="Crear cuenta">
    <h1>Crear cuenta</h1>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <x-form.input name="name" label="Nombre" autocomplete="name" />

        <x-form.input name="email" label="Email" type="email" autocomplete="email" />

        {{-- ⚠️ Nunca old('password'): una contraseña no se devuelve al navegador --}}
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
            @error('password') aria-invalid="true" @enderror>
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        {{-- El nombre exacto que espera la regla "confirmed" --}}
        <label for="password_confirmation">Repite la contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">

        <button type="submit">Crear cuenta</button>
    </form>
</x-layout>
```

**`store()`, versión 1: validar y crear.**

```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    $user = User::create($validated);

    dd($user);   // de momento, mirar qué se ha guardado
}
```

- **`unique:users,email`**: el email **no** puede estar ya en la tabla `users`.
- **`confirmed`**: tiene que llegar un campo `password_confirmation` **igual** a `password`.
- **`min:8`**: mínimo 8 caracteres.

Regístrate y mira la tabla `users`: la contraseña es algo como `$2y$12$Kd9…`. **Nadie ha llamado a `Hash::make()`**. ¿Quién la ha cifrado? El modelo `User`, que viene así de serie:

```php
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',   // 👈 al asignar password, Laravel la cifra sola
        ];
    }
}
```

- El *cast* **`hashed`** cifra la contraseña al asignarla. Por eso basta con `User::create($validated)`.
- `$2y$12$…` es **bcrypt**: el mismo formato que `password_hash()`.
- **`#[Hidden]`**: la contraseña **no aparece** al convertir el usuario a JSON (lo agradeceremos en la API de la sesión 12).
- `extends Authenticatable` convierte `User` en un modelo con el que **se puede iniciar sesión**.

> ⚠️ Un usuario creado con un `INSERT` en HeidiSQL tendrá la contraseña **en texto plano** y **nunca podrá entrar**. Créalos con el registro, el *seeder* o la *factory* (contraseña `password`).

**`store()`, versión 2: iniciar sesión.** El usuario ya existe, pero Laravel **todavía no sabe** que eres tú:

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [], [
            'name' => 'nombre',
            'password' => 'contraseña',
        ]);

        $user = User::create($validated);

        Auth::login($user);                     // 🔑 guarda su id en la sesión
        $request->session()->regenerate();      // 🔒 nuevo id de sesión

        return redirect()->route('activities.index')
            ->with('success', "¡Te damos la bienvenida, {$user->name}!");
    }
}
```

- **`Auth::login($user)`**: el momento 🔑, el equivalente de `$_SESSION['user_id'] = $id`.
- **`regenerate()`**: cambia el id de la sesión. Si alguien conocía el id anterior (***fijación de sesión***), ya no le sirve.
- 📏 **Regla: siempre que alguien inicia sesión, se regenera la sesión.**

**¿Cómo sé que estoy dentro?** Un saludo en la navegación, **solo si hay sesión**:

```blade
@auth
    <li>Hola, {{ auth()->user()->name }}</li>
@endauth
```

- `@auth … @endauth`: solo se pinta si hay sesión iniciada.
- `auth()->user()`: el **usuario** de la sesión, un objeto `User` normal (`->name`, `->email`, `->organizedActivities`…).

**✅ Punto de control:** me registro → veo «Hola, Ana» → en la tabla `sessions` aparece mi `user_id`.

### 8.4. Paso 2 · Logout y login

**Primero, poder salir** (si no, para probar el login habría que borrar la cookie a mano):

```bash
php artisan make:controller Auth/SessionController
```

```php
public function destroy(Request $request): RedirectResponse
{
    Auth::logout();                             // olvida al usuario
    $request->session()->invalidate();          // vacía la sesión
    $request->session()->regenerateToken();     // nuevo token CSRF

    return redirect()->route('home');
}
```

```php
use App\Http\Controllers\Auth\SessionController;

Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
```

En la navegación, el botón es un **formulario**:

```blade
@auth
    <li>
        <form method="POST" action="{{ route('logout') }}" class="nav-form">
            @csrf
            <button type="submit" class="secondary outline">Salir</button>
        </form>
    </li>
@endauth
```

> ❓ **¿Por qué un formulario y no un enlace?** Un enlace es un **GET**, y un GET nunca debe cambiar nada (sesión 7). Si `/logout` fuera GET, cualquier web podría cerrarte la sesión con un `<img src="http://activate.test/logout">`. Con **POST + `@csrf`**, solo puede hacerlo un formulario **de Actívate**.

**El formulario de login.** Rutas:

```php
Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store']);
```

Vista `resources/views/auth/login.blade.php`:

```blade
<x-layout title="Entrar">
    <h1>Entrar</h1>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <x-form.input name="email" label="Email" type="email" autocomplete="email" />

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="current-password"
            @error('password') aria-invalid="true" @enderror>
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
</x-layout>
```

Ahora que existe la ruta `login`, añade en el registro el enlace inverso: `<p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Entra</a></p>`.

**`SessionController@store`: comprobar y entrar.**

```php
public function create(): View
{
    return view('auth.login');
}

public function store(Request $request): RedirectResponse
{
    // Solo comprobamos que lleguen los datos: nada de unique ni min:8 (eso era para crear la cuenta)
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();     // 🔒 ¡la regla!

        return redirect()->route('activities.index')
            ->with('success', 'Has iniciado sesión.');
    }

    return back()
        ->withErrors(['email' => 'El email o la contraseña no son correctos.'])
        ->onlyInput('email');
}
```

¿Qué hace `Auth::attempt($credentials)`?

1. Busca en `users` el usuario con **ese email**.
2. Compara la contraseña con el *hash* guardado (`Hash::check()`, el equivalente de `password_verify()`).
3. Si coincide, hace **`Auth::login($user)`** por dentro y devuelve `true`.
4. Si no, devuelve `false` y **no** inicia sesión.

> 🔍 **Registro** → ya tenemos el usuario → `Auth::login($user)`. **Login** → hay que buscarlo y comprobarlo → `Auth::attempt($credentials)`. Los dos acaban en el mismo 🔑.

- **Un único mensaje de error**, sin decir cuál de los dos falla. Si dijeras «ese email no existe», cualquiera podría averiguar quién tiene cuenta (***enumeración de usuarios***).
- `withErrors([...])` añade un error a mano, como si lo hubiera generado la validación.
- `onlyInput('email')`: devuelve al formulario el email, **pero no la contraseña**.

**Enlaces para invitados** en la navegación:

```blade
@guest
    <li><a href="{{ route('login') }}">Entrar</a></li>
    <li><a href="{{ route('register') }}" role="button">Crear cuenta</a></li>
@endguest
```

**✅ Punto de control:** salir → entrar con `demo@activate.test` / `password` → con la contraseña mal, error y **se conserva el email**.

### 8.5. Paso 3 · ¿Quién ha iniciado sesión?

| En un controlador | En una vista |
|---|---|
| `$request->user()` → `User`, o `null` si no hay sesión | `@auth … @endauth` |
| `Auth::user()` → lo mismo, con la fachada | `@guest … @endguest` |
| `Auth::id()` → solo el id | `auth()->user()->name` |
| `Auth::check()` → `true` / `false` | |

Usaremos `$request->user()`: así se ve en la firma del método que depende de la petición. Devuelve **un modelo `User` normal**, con sus campos y relaciones.

### 8.6. Proteger rutas con los middleware `auth` y `guest`

Todavía hay dos problemas:

1. **Invitados donde no deben:** sin sesión, `/activities/create` se abre.
2. **Usuarios donde no hace falta:** con sesión, `/login` y `/register` se siguen abriendo.

La solución son dos **middleware**: «porteros» que se ponen **delante de una ruta** y deciden si la petición pasa.

| Middleware | Deja pasar si… | Si no… |
|---|---|---|
| **`auth`** | **Hay** sesión | Redirige a la ruta llamada **`login`** |
| **`guest`** | **No** hay sesión | Redirige a la página de inicio |

Reorganiza las rutas de autenticación en `routes/web.php`:

```php
// Solo para invitados
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // El middleware auth redirige a la ruta llamada exactamente "login"
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

// Solo con sesión
Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});
```

Y en el recurso de actividades, **ver es público; crear, editar y borrar exige sesión**:

```php
Route::resource('activities', ActivityController::class)
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');
```

- **`->middleware('auth')`**: para **una** ruta.
- **`Route::middleware('guest')->group(...)`**: para **varias** rutas a la vez.
- **`->middlewareFor([...], 'auth')`**: para **algunas** de las 7 acciones de un `Route::resource`.

Compruébalo con `php artisan route:list -v`: la opción `-v` muestra los middleware de cada ruta.

### 8.7. ¡Adiós, usuario demo!

En `ActivityController@store` (y quita el `use App\Models\User;`, que ya no hace falta):

```php
public function store(StoreActivityRequest $request): RedirectResponse
{
    // Organiza quien ha iniciado sesión. Nunca es null: store tiene el middleware auth.
    $activity = $request->user()->organizedActivities()->create($request->validated());

    return redirect()->route('activities.show', $activity)
        ->with('success', 'Actividad publicada.');
}
```

- Solo cambia **quién** organiza: el usuario de la sesión. `user_id` se sigue rellenando solo, a través de la relación.
- ¿Y si `$request->user()` es `null`? **No puede serlo**: sin sesión, el middleware `auth` corta el paso antes.

### 8.8. Volver a donde ibas: `intended()`

Sin sesión, pulsas *Nueva actividad* → `auth` te manda al login → entras… y apareces en el **listado**. ¡Tú querías crear una actividad! Cuando `auth` corta el paso, **apunta en la sesión** la URL que querías visitar. `intended()` la recupera:

```php
if (Auth::attempt($credentials)) {
    $request->session()->regenerate();

    // A donde iba; si no iba a ningún sitio, al listado
    return redirect()->intended(route('activities.index'))
        ->with('success', 'Has iniciado sesión.');
}
```

### 8.9. La navegación según el estado

`resources/views/partials/nav.blade.php` completo:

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
        <li>
            <a href="{{ route('contact-messages.index') }}"
                @if (request()->routeIs('contact-messages.*')) aria-current="page" @endif>Mensajes</a>
        </li>

        {{-- Ocultar un enlace no protege nada: la protección de verdad es el middleware de la ruta --}}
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
```

(El enlace a `profile.edit` es del reto, 8.10. Si aún no lo has hecho, déjalo para después: sin la ruta daría `Route [profile.edit] not defined`.)

Para que el botón *Salir* no descuadre el menú, al final de `public/css/app.css`:

```css
/* Botón «Salir» dentro de la navegación (sesión 8) */
.nav-form {
    margin: 0;
}

.nav-form button {
    margin: 0;
    padding: 0.4rem 0.9rem;
}
```

Y en `activities/show.blade.php` e `index.blade.php`, envuelve los botones **Editar / Borrar** en `@auth … @endauth`, para que los invitados no los vean.

> ⚠️ **Hay un agujero.** Entra con tu usuario y escribe a mano `/activities/3/edit`, una actividad **de otra persona**. ¿Puedes editarla? ¿Y borrarla? Estás **autenticado** (sabemos quién eres), pero nadie comprueba si estás **autorizado** (si es tuya). 👉 Sesión 9.

### 8.10. Reto: mi perfil

Una página **«Mi perfil»** (solo con sesión) para cambiar **nombre** y **email**:

1. `GET /profile` → formulario con los datos actuales.
2. `PUT /profile` → validar, guardar y volver con un mensaje *flash*.
3. El email sigue siendo **único**… salvo con respecto **al propio usuario**.
4. Enlace en la navegación con el nombre del usuario.

**⭐ Extra 1 · Recordarme**: casilla en el login para seguir dentro al cerrar el navegador.
**⭐ Extra 2 · Cambiar la contraseña** en una página aparte, `/profile/password`.

**Un componente un poco más flexible.** Para rellenar los campos con los datos del usuario, `<x-form.input>` (sesión 6) acepta ahora un valor inicial:

```blade
@props(['name', 'label', 'type' => 'text', 'value' => null])

<label for="{{ $name }}">{{ $label }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
    @error($name) aria-invalid="true" @enderror
    {{ $attributes }}>
@error($name)
    <small class="field-error">{{ $message }}</small>
@enderror
```

`old($name, $value)` es el mismo truco de la sesión 7: si falló la validación, lo que se escribió; si no, el valor inicial.

**Rutas** (dentro del grupo `auth`):

```php
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});
```

**Controlador** (`php artisan make:controller ProfileController`):

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                // Único… salvo con respecto al propio usuario
                Rule::unique('users')->ignore($request->user()),
            ],
        ], [], [
            'name' => 'nombre',
        ]);

        $request->user()->update($validated);

        return back()->with('success', 'Perfil actualizado.');
    }

    public function editPassword(): View
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],   // coincide con la contraseña actual
            'password' => ['required', 'confirmed', 'min:8'],
        ], [], [
            'current_password' => 'contraseña actual',
            'password' => 'nueva contraseña',
        ]);

        $request->user()->update(['password' => $validated['password']]);   // el cast hashed la cifra

        return redirect()->route('profile.edit')
            ->with('success', 'Contraseña cambiada.');
    }
}
```

- Con `'unique:users,email'` a secas, guardar el perfil **sin cambiar el email** daría error («ya está en uso»… ¡por ti mismo!). `Rule::unique('users')->ignore($request->user())` excluye tu propia fila.
- La regla **`current_password`** comprueba que el campo coincide con la contraseña del usuario de la sesión.

**Vistas.** `resources/views/profile/edit.blade.php`:

```blade
<x-layout title="Mi perfil">
    <h1>Mi perfil</h1>

    <form method="POST" action="{{ route('profile.update') }}" novalidate>
        @csrf
        @method('PUT')

        <x-form.input name="name" label="Nombre" :value="$user->name" autocomplete="name" />

        <x-form.input name="email" label="Email" type="email" :value="$user->email" autocomplete="email" />

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('profile.password.edit') }}">Cambiar la contraseña</a></p>
</x-layout>
```

`resources/views/profile/password.blade.php` sigue el mismo patrón con `current_password`, `password` y `password_confirmation`, todos `type="password"` y **sin `old()`**:

```blade
<x-layout title="Cambiar la contraseña">
    <p><a href="{{ route('profile.edit') }}">← Volver a mi perfil</a></p>

    <h1>Cambiar la contraseña</h1>

    <form method="POST" action="{{ route('profile.password.update') }}" novalidate>
        @csrf
        @method('PUT')

        <label for="current_password">Contraseña actual</label>
        <input id="current_password" name="current_password" type="password" autocomplete="current-password"
            @error('current_password') aria-invalid="true" @enderror>
        @error('current_password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="password">Nueva contraseña</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
            @error('password') aria-invalid="true" @enderror>
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="password_confirmation">Repite la nueva contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">

        <button type="submit">Cambiar la contraseña</button>
    </form>
</x-layout>
```

**⭐ Recordarme.** En el login, una casilla:

```blade
<label>
    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
    Recordarme en este equipo
</label>
```

Y en `SessionController@store`, el **segundo parámetro** de `attempt()`:

```php
if (Auth::attempt($credentials, $request->boolean('remember'))) {
```

> ⚠️ El error típico es meter `remember` **dentro** de `$credentials`: `attempt()` buscaría un usuario con una columna `remember` y siempre fallaría. Tras marcar la casilla, mira la columna `remember_token` de `users` y la cookie `remember_web_…` en F12 → *Application* → *Cookies*.

### 8.11. Tests

Desde ahora, crear o editar actividades exige sesión, así que los tests de las sesiones 6 y 7 **inician sesión** antes de enviar formularios con `actingAs()`:

```php
protected function setUp(): void
{
    parent::setUp();

    $this->user = User::factory()->create();
    $this->category = Category::factory()->create(['name' => 'Tecnología']);

    // Desde la sesión 8, crear actividades exige haber iniciado sesión
    $this->actingAs($this->user);
}
```

`tests/Feature/AuthenticationTest.php` y `tests/Feature/ProfileTest.php` comprueban el registro, el login, el logout, los middleware y el perfil:

```php
$this->assertAuthenticatedAs($user);   // hay sesión, y es de este usuario
$this->assertGuest();                  // no hay sesión

$this->get(route('activities.create'))->assertRedirect(route('login'));   // el middleware auth
```

```bash
php artisan test
```

### ✅ Comprueba la sesión 8

| Sin sesión | Esperado |
|---|---|
| Ver el listado y un detalle | ✅ Se ve (sin botones Editar / Borrar) |
| `/activities/create` | → login → al entrar, **vuelves al formulario** |
| `/profile` | → login |

| Con sesión | Esperado |
|---|---|
| `/login` o `/register` | → inicio |
| Crear una actividad | Su `user_id` es **el tuyo** (míralo en HeidiSQL) |
| Cambiar el nombre en *Mi perfil* | El nombre nuevo aparece en el menú |
| Guardar el perfil sin cambiar el email | **Sin** error |
| Salir | Tu `user_id` desaparece de la tabla `sessions` |

> 💡 **¿Y los *starter kits*?** En un proyecto real, `laravel new` ofrece *starter kits* oficiales (React, Vue, Svelte o Livewire) que generan todo esto en un minuto, y más: recuperar la contraseña por correo, verificar el email, autenticación en dos pasos… Por debajo usan **Laravel Fortify**. Lo hemos hecho a mano para **entender** cada pieza: cuando uses uno, las reconocerás todas.

Compara: `git diff sesion-07 sesion-08`.

---

## 9. Sesión 9 → tag `sesion-09`: autorización y middleware

**Objetivo:** cerrar el agujero de la sesión 8. Entra como `demo@activate.test` y escribe a mano `/activities/3/edit`: si la actividad 3 es de otra persona… **puedes editarla**. Y borrarla. En esta sesión:

- **Paso 1 · *Policy***: solo quien **organiza** una actividad puede editarla o borrarla.
- **Paso 2 · Administración**: un rol `is_admin` que **puede con todo**.
- **Paso 3 · Middleware propio**: una zona **`/admin`** solo para la administración.

### 9.1. ¿Qué es autorizar?

| | Pregunta | Ejemplo en Actívate | Sesión |
|---|---|---|---|
| **Autenticación** | ¿**Quién** eres? | «Soy Ana, y lo demuestro con mi contraseña» | 8 ✅ |
| **Autorización** | ¿Qué **puedes** hacer? | «Ana solo puede editar **sus** actividades» | **9** |

- El middleware `auth` solo responde a la **primera** pregunta: deja pasar a **cualquiera** con sesión.
- Cuando la respuesta a la segunda es «no», el servidor contesta **403 Prohibido**: *«sé quién eres, pero esto no puedes hacerlo»*.

> 🔓 Este fallo tiene nombre: **IDOR** (*Insecure Direct Object Reference*: cambiar el id de la URL para llegar a algo ajeno). Forma parte de *Broken Access Control*, el **nº 1 del OWASP Top 10**.

Antes de programar, escribimos **en palabras** quién puede hacer qué. Esta tabla es el guion de la sesión:

| Acción | ¿Quién puede? | ¿Cómo? |
|---|---|---|
| Ver el listado y el detalle | Todo el mundo, también los invitados | Nada que hacer |
| Crear una actividad | Cualquiera **con sesión** | Middleware `auth` (sesión 8) ✅ |
| Editar o borrar una actividad | **Quien la organiza**… o la **administración** | ***Policy*** (pasos 1 y 2) |
| Entrar en `/admin` | Solo la **administración** | **Middleware propio** (paso 3) |

**Primera idea: un `if` en el controlador.**

```php
public function edit(Request $request, Activity $activity)
{
    if ($request->user()->id !== $activity->user_id) {
        abort(403);    // corta aquí y responde «403 Prohibido»
    }
    // …
}
```

Funciona, pero habría que **copiarlo** en `edit`, `update` y `destroy`, y otra vez en la **vista** para ocultar los botones. Y cuando llegue la administración, cambiar los cuatro sitios sin olvidar ninguno. Mejor escribir la regla **una sola vez** y **preguntar por ella** donde haga falta: eso es una ***policy***.

### 9.2. Paso 1 · La *policy*

```bash
php artisan make:policy ActivityPolicy --model=Activity
```

- Se crea `app/Policies/ActivityPolicy.php`.
- Laravel la **encuentra sola** por el nombre: `Activity` → `ActivityPolicy`.
- Artisan genera siete métodos de ejemplo: **deja solo los que uses**. Si un método no existe, Laravel **deniega**.

```php
<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;

class ActivityPolicy
{
    /**
     * ¿Puede $user editar $activity? Solo quien la organiza.
     */
    public function update(User $user, Activity $activity): bool
    {
        return $user->id === $activity->user_id;
    }

    /**
     * ¿Puede $user borrar $activity? Solo quien la organiza.
     */
    public function delete(User $user, Activity $activity): bool
    {
        return $user->id === $activity->user_id;
    }
}
```

Cada método es **una pregunta**: responde `true` (puede) o `false` (no puede).

**Preguntar a la *policy* desde el controlador** (`ActivityController`, añade `use Illuminate\Support\Facades\Gate;`):

```php
public function edit(Activity $activity): View
{
    // ¿Puede actualizar esta actividad? (ActivityPolicy@update). Si no → 403.
    Gate::authorize('update', $activity);

    return view('activities.edit', [
        'activity' => $activity,
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function destroy(Activity $activity): RedirectResponse
{
    Gate::authorize('delete', $activity);   // ActivityPolicy@delete

    $activity->delete();

    return redirect()->route('activities.index')
        ->with('success', 'Actividad eliminada.');
}
```

- `Gate::authorize('update', $activity)`: como `$activity` es un `Activity`, Laravel busca `ActivityPolicy` y llama a su método `update()`.
- El **usuario no se lo pasas tú**: Laravel pone el de la sesión.
- `true` → el controlador **sigue**; `false` → **403** y no se ejecuta nada más.
- ¿Por qué `'update'` en `edit`? Porque el formulario de edición sirve **para actualizar**: es el mismo permiso.

**¿Y `update`? La *Form Request*.** En la sesión 7 dejamos un aviso: *«En la sesión 9 cambiará `authorize()`»*. Ha llegado el momento, en `app/Http/Requests/UpdateActivityRequest.php`:

```php
class UpdateActivityRequest extends StoreActivityRequest
{
    public function authorize(): bool
    {
        // $this->route('activity'): la actividad de la URL {activity}, ya convertida en modelo
        return $this->user()->can('update', $this->route('activity'));
    }
}
```

- Una *Form Request* ejecuta **`authorize()` antes que `rules()`**: si devuelve `false` → **403**.
- `->can(...)` pregunta a la misma *policy*, pero devuelve `true` / `false` en vez de cortar.
- ¿Hace falta, si ya protegemos `edit`? **Sí**: el `PUT` se puede enviar **sin pasar por el formulario** (F12, copiando el HTML…).

**En las vistas: `@can`.** En `activities/show.blade.php`, sustituye el `@auth` de la sesión 8 por un `@can` en cada botón:

```blade
<div class="actions">
    @can('update', $activity)
        <a href="{{ route('activities.edit', $activity) }}" role="button" class="secondary">Editar</a>
    @endcan

    @can('delete', $activity)
        <form method="POST" action="{{ route('activities.destroy', $activity) }}"
            onsubmit="return confirm('¿Seguro que quieres borrar esta actividad?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="contrast">Borrar</button>
        </form>
    @endcan
</div>
```

Y lo mismo en el enlace *Editar* de las tarjetas de `activities/index.blade.php` (`@can('update', $activity)`).

- `@can … @endcan`: lo de dentro solo se pinta si la *policy* dice que **sí**.
- Para un **invitado**, `@can` siempre es `false`: no hace falta añadir `@auth`.

> ⚠️ **Ocultar un botón no es seguridad.** Cualquiera puede escribir la URL a mano. `@can` mejora la experiencia; lo que **protege** es el servidor (`Gate::authorize`, *Form Request*). **Hacen falta las dos cosas.**

**Una regla, tres sitios:**

| Dónde | Código | Si no puede… |
|---|---|---|
| Controlador (`edit`, `destroy`) | `Gate::authorize('update', $activity)` | **403** |
| *Form Request* (`update`) | `$this->user()->can('update', …)` en `authorize()` | **403** |
| Vista (`show`, `index`) | `@can('update', $activity)` | El botón **no se pinta** |

La regla vive **en un solo sitio**: `ActivityPolicy`. Si mañana cambia, se cambia allí.

> 📌 Otras formas que verás en la documentación: en la ruta, `->can('update', 'activity')`, o con el atributo `#[Authorize('update', 'activity')]` en el método. En tutoriales anteriores a Laravel 11 verás `$this->authorize(…)`: hoy se escribe `Gate::authorize(…)`.

**✅ Punto de control** (entra con `demo@activate.test` / `password`): en **tu** actividad ves los botones y puedes editarla; en una **ajena** no hay botones, y `/activities/{id}/edit` escrito a mano da **403**.

### 9.3. Paso 2 · El rol de administración

Un campo booleano en `users`:

```bash
php artisan make:migration add_is_admin_to_users_table
```

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_admin')->default(false)->after('password');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('is_admin');
    });
}
```

En `app/Models/User.php`, el *cast* y un valor por defecto:

```php
/**
 * Valores por defecto de un usuario recién creado, antes de leerlo de la BD
 * (los mismos que el default() de la migración).
 *
 * @var array<string, mixed>
 */
protected $attributes = [
    'is_admin' => false,
];

protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',   // ⚠️ NO va en #[Fillable]
    ];
}
```

- **¿Por qué `$attributes`?** Un usuario recién creado con `User::create()` **no se vuelve a leer** de la BD: el `default(false)` de la migración solo existe en MySQL, y en PHP `is_admin` valdría `null`. `$attributes` da el mismo valor por defecto en PHP.
- **¿Por qué `is_admin` NO va en `#[Fillable]`?** `Fillable` son los campos que se pueden rellenar **de golpe con datos de un formulario**. Si estuviera ahí y algún día guardáramos `$request->all()`, bastaría con añadir `<input name="is_admin" value="1">` al registro para hacerse administrador.

En `database/factories/UserFactory.php`, un *state* para crear administradores (las *factories* **no miran** `#[Fillable]`):

```php
/**
 * State: usuario de la administración (las factories no miran #[Fillable]).
 */
public function admin(): static
{
    return $this->state(fn (array $attributes) => [
        'is_admin' => true,
    ]);
}
```

Y en `DatabaseSeeder`, después del usuario demo:

```php
// Administración (sesión 9): puede editar y borrar cualquier actividad y entrar en /admin
User::factory()->admin()->create([
    'name' => 'Administración',
    'email' => 'admin@activate.test',
]);
```

```bash
php artisan migrate:fresh --seed
```

> ⚠️ `migrate:fresh` **borra todas las tablas**: los usuarios que hayas registrado a mano desaparecen.

**`before()`: la administración puede con todo.** En `ActivityPolicy`:

```php
/**
 * Se ejecuta ANTES que update() o delete().
 */
public function before(User $user, string $ability): ?bool
{
    if ($user->is_admin) {
        return true;      // ✅ permitido, sin mirar nada más
    }

    return null;          // 🤷 «yo no decido»: que decida update() o delete()
}
```

- **No hay que tocar** el controlador, la *Form Request* ni las vistas: todos preguntan a la *policy*.
- ⚠️ Devuelve **`null`**, no `false`: un `false` **prohibiría** todo a quien no es administración, ¡también editar lo suyo!

| Quién | Actividad | `before()` | `update()` | Resultado |
|---|---|---|---|---|
| Ana | La suya | `null` | `true` | ✅ |
| Ana | La de Luis | `null` | `false` | ⛔ 403 |
| Administración | Cualquiera | `true` | *(ni se llama)* | ✅ |

**✅ Punto de control:** con `admin@activate.test` / `password` ves *Editar* y *Borrar* en **todas** las actividades, y funcionan. Con `demo@activate.test`, todo sigue como en el paso 1.

### 9.4. Paso 3 · Middleware propio y zona `/admin`

Ya usas dos middleware: `auth` y `guest`. Son **capas** que la petición atraviesa **antes** de llegar al controlador:

```
Petición ──► [grupo web: cookies, sesión, CSRF, binding…] ──► [auth] ──► [admin] ──► Controlador
                                                                │           │
                                                          sin sesión     no es admin
                                                           → login         → 403
```

- Cada capa mira la petición y **la deja pasar** a la siguiente… o **la corta** (redirige, 403).
- El **grupo `web`** lo pone Laravel en todas las rutas de `routes/web.php`.

**¿Por qué un middleware y no una *policy*?**

- ***Policy***: ¿puede hacer **esta acción** con **este** recurso? *«¿Puede Ana editar la actividad 3?»* Depende de qué actividad sea → se pregunta en el controlador.
- **Middleware**: ¿puede **entrar en esta zona**? *«¿Puede Ana entrar en `/admin`?»* Da igual qué página sea → se decide **antes** de llegar a ningún controlador, con **una línea** en las rutas. Todas las rutas de `/admin` quedan protegidas a la vez.

**Crear el middleware:**

```bash
php artisan make:middleware EnsureUserIsAdmin
```

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ?->: si no hay sesión, user() es null y no da error
        if (! $request->user()?->is_admin) {
            abort(403, 'Acceso reservado a la administración.');
        }

        return $next($request);   // ✅ la deja pasar a la siguiente capa
    }
}
```

- `handle()` recibe la petición y `$next`, «la siguiente capa».
- Si no es administración → `abort(403)`: la petición no sigue.
- Si lo es → `return $next($request)`: la deja pasar.

**Darle un nombre corto (alias).** Para escribir `'admin'` en las rutas, igual que `'auth'`, en `bootstrap/app.php`:

```php
use App\Http\Middleware\EnsureUserIsAdmin;

return Application::configure(basePath: dirname(__DIR__))
    // …
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,     // nombre corto => clase
        ]);
    })
    // …
```

`auth` y `guest` ya vienen registrados de serie. Sin el alias, Laravel buscaría una clase llamada `admin`: *Target class [admin] does not exist*.

**El grupo `/admin`** (al final de `routes/web.php`):

```php
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

// Primero auth (¿hay sesión? si no → login), después admin (si no → 403)
Route::middleware(['auth', 'admin'])
    ->prefix('admin')       // las URL empiezan por /admin
    ->name('admin.')        // los nombres empiezan por admin.
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        // Mensajes de contacto (sesión 7), ahora solo para la administración
        Route::resource('contact-messages', ContactMessageController::class)
            ->only(['index', 'show', 'update', 'destroy']);

        // CRUD de categorías (el detalle público sigue en /categories/{slug})
        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);
    });
```

| Método | Qué hace | Resultado |
|---|---|---|
| `middleware(['auth', 'admin'])` | Todas las rutas del grupo pasan por **los dos porteros** | |
| `prefix('admin')` | Las URL empiezan por `/admin` | `/admin/categories` |
| `name('admin.')` | Los **nombres** empiezan por `admin.` | `route('admin.categories.index')` |

> ❓ **¿Por qué `auth` y después `admin`?** Primero: ¿hay sesión? (si no → al login). Después: ¿es administración? (si no → 403). Al revés, un invitado recibiría un 403 en vez de ir al login.
>
> `as AdminCategoryController` da otro nombre a la clase al importarla: ya existe un `CategoryController` (el público) y no pueden llamarse igual en el mismo fichero.

**Los mensajes de contacto pasan a `/admin`.** Borra el `Route::resource('contact-messages', …)` que tenías suelto (ahora está dentro del grupo), mueve sus vistas a `resources/views/admin/contact-messages/` y cambia en ellas y en `ContactMessageController` los nombres: `route('contact-messages.…')` → `route('admin.contact-messages.…')` y `view('contact-messages.…')` → `view('admin.contact-messages.…')`. Quita también el enlace *Mensajes* del menú.

**Un *gate* para el menú.** ¿Cómo mostramos el enlace *Administración* solo a quien puede entrar? En `app/Providers/AppServiceProvider.php`:

```php
use App\Models\User;
use Illuminate\Support\Facades\Gate;

public function boot(): void
{
    // …
    Gate::define('access-admin', fn (User $user): bool => $user->is_admin);
}
```

```blade
{{-- partials/nav.blade.php, antes del @auth --}}
@can('access-admin')
    <li>
        <a href="{{ route('admin.dashboard') }}"
            @if (request()->routeIs('admin.*')) aria-current="page" @endif>Administración</a>
    </li>
@endcan
```

- Un ***gate*** es un permiso **suelto**: una función con nombre que responde sí o no.
- A diferencia de la *policy*, **no depende de un modelo**. Se usa con el mismo `@can`.
- ⚠️ Otra vez: ocultar el enlace **no protege** `/admin`. Lo protege el **middleware**.

**El panel** `resources/views/admin/dashboard.blade.php`:

```blade
<x-layout title="Administración">
    <h1>Administración</h1>

    <div class="cards">
        <article>
            <h3><a href="{{ route('admin.contact-messages.index') }}">Mensajes de contacto</a></h3>
            <p><small>Lee, marca como leídos y borra los mensajes del formulario de contacto.</small></p>
        </article>

        <article>
            <h3><a href="{{ route('admin.categories.index') }}">Categorías</a></h3>
            <p><small>Crea, edita y borra las categorías de las actividades.</small></p>
        </article>
    </div>
</x-layout>
```

**Listado de categorías:**

```bash
php artisan make:controller Admin/CategoryController --resource --model=Category
```

```php
// app/Http/Controllers/Admin/CategoryController.php
public function index(): View
{
    return view('admin.categories.index', [
        // withCount: añade activities_count a cada categoría con una sola consulta
        'categories' => Category::withCount('activities')->orderBy('name')->get(),
    ]);
}
```

```blade
{{-- resources/views/admin/categories/index.blade.php --}}
<x-layout title="Categorías">
    <p><a href="{{ route('admin.dashboard') }}">← Administración</a></p>

    <h1>Categorías</h1>

    <p><a href="{{ route('admin.categories.create') }}" role="button">Nueva categoría</a></p>

    <table>
        <thead>
            <tr><th>Nombre</th><th>Slug</th><th>Actividades</th><th></th></tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>{{ $category->activities_count }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.categories.edit', $category) }}">Editar</a>

                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                            onsubmit="return confirm('¿Seguro que quieres borrar «{{ $category->name }}»?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="contrast outline">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
```

**✅ Punto de control:** con `demo@…`, `/admin` da **403** y no hay enlace; con `admin@…`, ves el panel, los mensajes y las categorías. `php artisan route:list --path=admin` muestra todas las rutas del grupo.

### 9.5. Reto: CRUD de categorías

Completa `/admin/categories` con `create`, `store`, `edit`, `update` y `destroy`:

1. *Form Requests*: `name` obligatorio, máx. 50, **único** (al editar, ignorando la propia); `description` opcional, máx. 500.
2. El **`slug` no se escribe**: se genera del nombre con `Str::slug` («Robótica» → `robotica`).
3. **No se puede borrar una categoría con actividades**: vuelve al listado con *«No se puede borrar «Taller» porque tiene 7 actividades.»*
4. Todo protegido por `admin`: ¡ya lo está, por estar dentro del grupo!

**La columna `description`** no existía: otra migración.

```bash
php artisan make:migration add_description_to_categories_table
```

```php
public function up(): void
{
    Schema::table('categories', function (Blueprint $table) {
        $table->string('description', 500)->nullable()->after('slug');
    });
}

public function down(): void
{
    Schema::table('categories', function (Blueprint $table) {
        $table->dropColumn('description');
    });
}
```

Y añádela a `#[Fillable(['name', 'slug', 'description'])]` en `Category`.

**Form Requests** (`php artisan make:request StoreCategoryRequest` y `UpdateCategoryRequest`):

```php
class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // ya lo protege el middleware admin
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('categories', 'name')],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nombre', 'description' => 'descripción'];
    }
}
```

```php
class UpdateCategoryRequest extends StoreCategoryRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'name' => ['required', 'string', 'max:50', Rule::unique('categories', 'name')->ignore($this->route('category'))],
        ];
    }
}
```

- `...parent::rules()` es el operador de **desempaquetado** (*spread*): copia las reglas del padre y después sobrescribimos `name`.
- `->ignore($this->route('category'))`: al editar, el nombre puede coincidir con **el de la propia categoría**.

**El resto del controlador:**

```php
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Support\Str;

public function create(): View
{
    return view('admin.categories.create', ['category' => new Category]);
}

public function store(StoreCategoryRequest $request): RedirectResponse
{
    Category::create([
        ...$request->validated(),
        'slug' => Str::slug($request->validated('name')),
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Categoría creada.');
}

public function edit(Category $category): View
{
    return view('admin.categories.edit', ['category' => $category]);
}

public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
{
    $category->update([
        ...$request->validated(),
        'slug' => Str::slug($request->validated('name')),
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Categoría actualizada.');
}

public function destroy(Category $category): RedirectResponse
{
    $activitiesCount = $category->activities()->count();

    if ($activitiesCount > 0) {
        return back()->with('error', "No se puede borrar «{$category->name}» porque tiene {$activitiesCount} actividades.");
    }

    $category->delete();

    return redirect()->route('admin.categories.index')->with('success', 'Categoría eliminada.');
}
```

> 💡 ¿Por qué comprobar antes de borrar? La clave foránea `activities.category_id` es `restrictOnDelete()` (sesión 4): MySQL impediría el borrado con una **excepción** (pantalla de error). Comprobándolo antes damos un mensaje amable.
>
> 🤔 **Para debatir:** «Robótica» y «Robotica» generan el mismo *slug*, y el índice único de `slug` fallaría. ¿Cómo lo evitarías? (Validar también el *slug* generado, añadir un sufijo…)

**Vistas** con el mismo patrón que las actividades (sesión 7). El parcial `admin/categories/_form.blade.php`:

```blade
@csrf

<x-form.input name="name" label="Nombre" :value="$category->name" maxlength="50" />

<label for="description">Descripción <small>(opcional)</small></label>
<textarea id="description" name="description" rows="3" maxlength="500"
    @error('description') aria-invalid="true" @enderror>{{ old('description', $category->description) }}</textarea>
@error('description')
    <small class="field-error">{{ $message }}</small>
@enderror
```

`create.blade.php` (`action="{{ route('admin.categories.store') }}"`) y `edit.blade.php` (`route('admin.categories.update', $category)` + `@method('PUT')`) solo cambian el `<form>` y el botón.

**Mensaje *flash* de error.** En `partials/flash.blade.php`:

```blade
@if (session('error'))
    <div class="flash flash--error" role="alert">{{ session('error') }}</div>
@endif
```

```css
/* Mensaje flash de error (sesión 9) */
.flash--error {
    background: #ffebee;
    border-left: 4px solid #c62828;
    color: #b71c1c;
}

/* Botones dentro de una celda de tabla (administración) */
td.actions {
    display: table-cell;
}

td.actions > * {
    display: inline-block;
    margin-right: 0.5rem;
}

td.actions button {
    padding: 0.2rem 0.6rem;
    font-size: 0.9rem;
}
```

> **⭐ Para pensar:** ¿y un rol «moderación» que **lee** mensajes pero **no los borra**? ¿*Gate*, *policy* o middleware? ¿Bastaría un booleano? (Pista: un booleano no escala; una columna `role` y una `ContactMessagePolicy` sí.)

### 9.6. Tests

`tests/Feature/AuthorizationTest.php` automatiza la «prueba de penetración casera» y `tests/Feature/AdminCategoryTest.php` el reto. Los tests de los mensajes de contacto ahora entran como administración:

```php
$this->actingAs(User::factory()->admin()->create());

$this->get(route('activities.edit', $ajena))->assertForbidden();   // 403
```

```bash
php artisan test
```

### ✅ Comprueba la sesión 9: prueba de penetración casera 🕵️

Intenta **saltarte** las reglas, como haría un atacante:

| Quién | Qué intenta | Esperado | Lo para… |
|---|---|---|---|
| Invitado | `GET /activities/1/edit` | → login | `auth` |
| `demo@…` | Editar **su** actividad | ✅ | |
| `demo@…` | `GET /activities/{ajena}/edit` a mano | **403** | `Gate::authorize` |
| `demo@…` | Enviar el formulario de una ajena (copiando el HTML) | **403** | *Form Request* |
| `demo@…` | Borrar una ajena (formulario `DELETE` con F12) | **403** | `Gate::authorize` |
| `admin@…` | Editar o borrar **cualquiera** | ✅ | `before()` |
| Invitado | `GET /admin` | → login | `auth` |
| `demo@…` | `GET /admin` o `/admin/categories` | **403** | `admin` |
| `admin@…` | Crear «Robótica» | *slug* `robotica` | |
| `admin@…` | Borrar una categoría con actividades | Mensaje rojo, **sin excepción** | |

**Resumen: ¿qué herramienta uso?**

| Herramienta | Responde a… | En Actívate |
|---|---|---|
| **Middleware** | ¿Puede **entrar en esta zona**? | `auth` (crear, editar…) · `admin` (todo `/admin`) |
| ***Policy*** | ¿Puede hacer **esta acción** con **este** recurso? | `ActivityPolicy`: `update`, `delete` y `before` |
| ***Gate*** | ¿Tiene este **permiso** suelto, sin modelo? | `access-admin` (enlace del menú) |
| **`@can`** | ¿Pinto este botón o enlace? | Botones del detalle · menú |

**Protegen** (en el servidor): middleware, `Gate::authorize()`, `authorize()` de la *Form Request*. **Solo muestra u oculta** (en la vista): `@can`.

Compara: `git diff sesion-08 sesion-09`.

---

## 10. Sesión 12 → tag `sesion-12`: API REST

> 📌 **Sesiones 10 y 11.** Este repositorio salta de `sesion-09` a `sesion-12`: las inscripciones y el contenedor de servicios (sesión 10) y la subida de ficheros (sesión 11) todavía no están en él. Por eso en esta sesión **creamos aquí** los *scopes* `upcoming()` y `search()` que la API necesita, y el JSON de las actividades **no lleva** `image_url` (el *accessor* de la imagen es de la sesión 11).

**Objetivo:** hasta ahora cada petición devuelve una **página HTML** hecha con Blade. Pero una app de Vue (sesión 14) o una app móvil no quieren HTML: quieren **solo los datos**. En esta sesión abrimos una segunda «puerta» en Actívate que responde con **JSON**, usando los mismos modelos:

```
                       ┌─► routes/web.php ─► ActivityController ─► Vista Blade ─► HTML  (personas)
Modelos + BD ◄─────────┤
                       └─► routes/api.php ─► Api\V1\ActivityController ─► Resource ─► JSON  (programas)
```

- **Paso 1 · Primera ruta JSON**: preparar Laravel y probar con REST Client.
- **Paso 2 · Actividades en JSON**: listado y detalle en `/api/v1/activities`.
- **Paso 3 · API Resources**: decidir **qué datos** salen (¡sin emails!).
- **Paso 4 · Filtros y categorías**: `?search=`, `?category=`, `?per_page=`.

### 10.1. ¿Qué es una API REST?

Una **API** es una puerta para **programas**, no para personas: devuelve **datos** (JSON), no páginas. Si has hecho una en PHP «a mano»:

| PHP «a mano» | Laravel |
|---|---|
| `header('Content-Type: application/json')` + `echo json_encode($datos)` | `return $datos;` → Laravel lo convierte en JSON |
| `$_GET['search']` | `$request->query('search')` |
| `http_response_code(404); echo '{"error": …}'` | `abort(404)` → 404 con `{"message": …}` en JSON |
| `SELECT … LIMIT 10 OFFSET 20` | `->paginate(10)` |

En el lado del cliente ya sabes hacer `fetch('…').then(r => r.json())`. Hoy construimos **el otro lado**: el servidor que responde a ese `fetch`.

Una API **REST** sigue unas convenciones que ya conoces de `Route::resource` (sesión 7):

1. Las URL nombran **cosas** (recursos), en **plural**: `/activities`, `/activities/7`.
2. El **verbo HTTP** dice qué hacer: `GET` leer · `POST` crear · `PUT` modificar · `DELETE` borrar. Nada de `/getActivities` ❌.
3. Se responde con **JSON** y con un **código de estado** que significa algo.

| Petición | Qué devuelve | ¿Cuándo? |
|---|---|---|
| `GET /api/v1/activities` | El listado de actividades (paginado) | **Hoy** |
| `GET /api/v1/activities/7` | Una actividad | **Hoy** |
| `GET /api/v1/categories` | Las categorías | **Hoy** |
| `POST /api/v1/activities` | Crea una actividad | Sesión 13 (con *login*) |

**Códigos de estado.** El **número** de la respuesta le dice al programa cliente qué ha pasado, sin leer el texto:

| Código | Significa | | Código | Significa |
|---|---|---|---|---|
| **200** OK | Todo bien, aquí están los datos | | **201** Created | Creado (sesión 13) |
| **404** Not Found | Eso no existe | | **204** No Content | Borrado, sin nada que devolver |
| **422** Unprocessable | Datos no válidos (validación) | | **401** Unauthorized | No sé quién eres |
| **500** Server Error | Un fallo en nuestro código | | **403** Forbidden | Sé quién eres, pero no puedes |

Los ves en F12 → *Red*, columna *Estado*. Un 200 con un mensaje de error dentro confunde a cualquier cliente.

### 10.2. Paso 1 · Preparar la API

```bash
php artisan install:api
```

- Crea **`routes/api.php`** y lo registra en `bootstrap/app.php` (`api: __DIR__.'/../routes/api.php'`). Sus rutas empiezan por **`/api`** y **no** usan sesión ni CSRF: un programa no tiene cookies ni formularios.
- Instala **Sanctum** (`laravel/sanctum`), que usaremos en la sesión 13 para el *login* de la API, y su migración `personal_access_tokens`. Acepta ejecutar las migraciones.

> ⚠️ **Si `install:api` falla con `composer-runtime-api ^2.2 … found 2.1.0`**, tu Composer es demasiado antiguo para Laravel 13 (`composer --version` debe ser 2.2 o superior). Actualízalo con `composer self-update`. Con Laragon puedes usar el que trae: `php C:\laragon\bin\composer\composer.phar require laravel/sanctum:^4.0` y después `php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"` + `php artisan migrate`, que es lo mismo que hace `install:api`.

**Los errores, también en JSON.** En `bootstrap/app.php` le decimos a Laravel que en las rutas `api/*` responda **siempre** en JSON (404, 422 de validación, 500…), aunque el cliente no lo pida:

```php
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
    );
})
```

(Añade `use Illuminate\Http\Request;` arriba si no está.) Nada de páginas de error en HTML: un programa no sabría leerlas.

**La primera ruta.** Sustituye el contenido de `routes/api.php`:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return ['pong' => true, 'time' => now()];
});
```

Visita <http://activate.test/api/ping>:

```json
{ "pong": true, "time": "2026-12-03T09:15:00.000000Z" }
```

> 💡 Si una ruta devuelve un **array** (o un modelo), Laravel lo convierte en **JSON** y pone la cabecera `Content-Type: application/json`. Sin `json_encode`.

**Probar la API: REST Client.** El navegador solo hace `GET`. Para probar bien, instala la extensión **REST Client** de VS Code y crea un fichero **`api.http`** en la raíz del proyecto:

```http
@base = http://activate.test/api

### Ping
GET {{base}}/ping
Accept: application/json

### Algo que no existe
GET {{base}}/no-existe
Accept: application/json
```

- Encima de cada petición aparece **Send Request**.
- `###` separa las peticiones; `@base` es una variable.
- **`Accept: application/json`**: el cliente avisa «**quiero JSON**».
- El fichero **se guarda en Git**: documenta la API para el resto del equipo.

Desde PowerShell, con **`curl.exe`** (sin `.exe`, `curl` es otro comando de PowerShell):

```powershell
curl.exe -i -H "Accept: application/json" http://activate.test/api/ping
```

**✅ Punto de control:** `/api/ping` responde **200** con JSON; `/api/no-existe` responde **404** con un `message` en JSON. (Con `APP_DEBUG=true` el error trae también `exception`, `file` y `trace`: en producción solo sale el `message`.)

### 10.3. Paso 2 · Actividades en JSON

**Los *scopes* `upcoming()` y `search()`.** La condición «actividades futuras» se repite en el listado, el inicio, la categoría y el perfil, y la API también la necesita. La encapsulamos en el modelo `Activity`, igual que hicimos con `ContactMessage::unread()` en la sesión 7:

```php
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * Actividades futuras: Activity::upcoming(), $category->activities()->upcoming()…
 */
#[Scope]
protected function upcoming(Builder $query): void
{
    $query->where('starts_at', '>=', now());
}

/**
 * Busca un texto en el título o la descripción.
 */
#[Scope]
protected function search(Builder $query, string $term): void
{
    $query->where(function (Builder $query) use ($term) {
        $query->where('title', 'like', "%{$term}%")
            ->orWhere('description', 'like', "%{$term}%");
    });
}
```

> ¿Por qué el `where(function …)` en `search`? Sin él, el SQL sería `WHERE starts_at >= ? AND title LIKE ? OR description LIKE ?`. Por la precedencia del `AND`, saldrían actividades **pasadas** cuya descripción coincida. Con la *closure* se generan los **paréntesis**.

Y **sustituye** el `->where('starts_at', '>=', now())` de `ActivityController@index`, `HomeController`, `CategoryController` y `UserController` por `->upcoming()`.

**Las rutas: `/api/v1`.** En `routes/api.php`:

```php
use App\Http\Controllers\Api\V1;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::apiResource('activities', V1\ActivityController::class)
        ->only(['index', 'show']);
});
```

- **`apiResource`**: como `Route::resource`, pero **sin** `create` ni `edit` (en una API no hay formularios).
- **`only([...])`**: hoy solo leer. Crear y borrar, en la sesión 13.
- `use App\Http\Controllers\Api\V1;` importa el *namespace*: `V1\ActivityController` es `App\Http\Controllers\Api\V1\ActivityController`.

| Petición | Método | Nombre |
|---|---|---|
| `GET /api/v1/activities` | `index` | `api.v1.activities.index` |
| `GET /api/v1/activities/{activity}` | `show` | `api.v1.activities.show` |

> ❓ **¿Por qué `/v1`?** Cuando la app de Vue o la móvil usen la API, cambiar el JSON **las rompería**. Si algún día hay que cambiarlo, se publica una `/v2` y la `/v1` sigue funcionando.

Compruébalo con `php artisan route:list --path=api`.

**El controlador, versión 1:**

```bash
php artisan make:controller Api/V1/ActivityController --api --model=Activity
```

```php
class ActivityController extends Controller
{
    public function index()
    {
        return Activity::upcoming()->orderBy('starts_at')->paginate(10);
    }

    public function show(Activity $activity)
    {
        return $activity->load('organizer');
    }
}
```

- En su propia carpeta, **`Api/V1`**: no se mezcla con el `ActivityController` de la web.
- `--api` genera los métodos sin `create` ni `edit`.
- Devolvemos el **modelo tal cual** y Laravel lo convierte en JSON. ¿Funciona? Sí. ¿Es buena idea? 🤔

```json
// GET /api/v1/activities/12
{
  "id": 12,
  "user_id": 3,
  "category_id": 1,
  "title": "Taller de Git",
  "starts_at": "2026-12-10T15:00:00.000000Z",
  "created_at": "2026-11-02T10:31:07.000000Z",
  "updated_at": "2026-11-02T10:31:07.000000Z",
  "organizer": {
    "id": 3,
    "name": "Lucía Navarro",
    "email": "lucia@activate.test",
    "is_admin": false,
    ...
  }
}
```

- 😱 Sale el **email** del organizador: un dato personal a la vista de cualquiera.
- Salen columnas internas: `user_id`, `created_at`, `is_admin`…
- Si mañana renombras una columna en la BD, **cambia el JSON** y se rompe la app de Vue.
- Las fechas van en el formato que elija Laravel, no tú.

Necesitamos una capa que decida **qué sale** y **cómo**: un ***API Resource***.

**✅ Punto de control:** el listado trae `data` con 10 actividades; `/activities/1` trae una; `/activities/99999` da **404** en JSON (lo hace el *binding*)… y **ves el email** del organizador 😬.

### 10.4. Paso 3 · API Resources

Un ***API Resource*** es una clase con **un método**, `toArray()`, que devuelve el array que se enviará como JSON. Lo que no pongas, **no sale**. Puedes **renombrar**, dar **formato** y añadir datos **calculados**. Ese JSON es el **contrato** con los clientes: aunque cambie la BD, el contrato se mantiene.

```bash
php artisan make:resource UserResource
php artisan make:resource CategoryResource
php artisan make:resource ActivityResource
```

Se crean en `app/Http/Resources/`. Dentro, **`$this`** es el modelo.

**`UserResource`**: solo lo imprescindible.

```php
/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            // el email NO: es un dato personal
        ];
    }
}
```

> 🧠 Publicar **solo lo necesario** es una obligación de protección de datos (RGPD): se llama **minimización**. (`@mixin User` solo sirve para que el editor autocomplete `$this->name`.)

**`CategoryResource`**:

```php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        'slug' => $this->slug,
        'description' => $this->description,
        'activities_count' => $this->whenCounted('activities'),   // paso 4
    ];
}
```

**`ActivityResource`**:

```php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'description' => $this->description,
        'location' => $this->location,
        'starts_at' => $this->starts_at->toIso8601String(),   // "2026-12-10T16:00:00+00:00"
        'capacity' => $this->capacity,
        'attendees_count' => $this->whenCounted('attendees'),
        'available_spots' => $this->whenCounted('attendees', fn (int $count) => max(0, $this->capacity - $count)),
        'category' => CategoryResource::make($this->whenLoaded('category')),
        'organizer' => UserResource::make($this->whenLoaded('organizer')),   // id y name, sin email
        'links' => [
            'self' => route('api.v1.activities.show', $this->resource),
            'web' => route('activities.show', $this->resource),   // la usará Vue (sesión 14)
        ],
    ];
}
```

- Fechas en **ISO 8601**: JavaScript las entiende con `new Date(...)`.
- El organizador pasa por **`UserResource`**: **sin email**.
- `$this->resource` es el modelo original (para pasárselo a `route()`).

**Usar los resources** en el controlador:

```php
use App\Http\Resources\ActivityResource;

public function index(): AnonymousResourceCollection
{
    $activities = Activity::query()
        ->with(['category', 'organizer'])
        ->withCount('attendees')
        ->upcoming()
        ->orderBy('starts_at')
        ->paginate(10);

    return ActivityResource::collection($activities);
}

public function show(Activity $activity): ActivityResource
{
    $activity->load(['category', 'organizer'])->loadCount('attendees');

    return ActivityResource::make($activity);
}
```

- **`::make($activity)`** → **una** actividad. **`::collection($activities)`** → **una lista**, con la paginación incluida.
- **`whenLoaded('category')`**: la categoría sale **solo si la cargaste** con `with()` o `load()`. Si no, la clave **no aparece**… y no se lanza ninguna consulta de más (y `preventLazyLoading` de la sesión 5 no salta).
- **Plazas libres**: la app querrá mostrar «13 plazas libres» y la BD no tiene esa columna. `withCount('attendees')` añade `attendees_count` con **una sola consulta**; **`whenCounted`** es como `whenLoaded`, pero para los contadores. En `show`, lo mismo con **`loadCount('attendees')`**. `max(0, …)`: nunca un número negativo.

**La respuesta paginada:**

```json
{
  "data": [
    {
      "id": 12,
      "title": "Taller de Git",
      "starts_at": "2026-12-10T16:00:00+00:00",
      "capacity": 18,
      "attendees_count": 5,
      "available_spots": 13,
      "category": { "id": 1, "name": "Taller", "slug": "taller", "description": null },
      "organizer": { "id": 3, "name": "Lucía Navarro" },
      "links": { "self": "…/api/v1/activities/12", "web": "…/activities/12" }
    }
  ],
  "links": { "first": "…?page=1", "last": "…?page=3", "prev": null, "next": "…/api/v1/activities?page=2" },
  "meta": { "current_page": 1, "last_page": 3, "per_page": 10, "total": 24, … }
}
```

- **`data`**: las actividades, cada una pasada por `ActivityResource`.
- **`links`**: las URL de la página siguiente y la anterior (`null` si no hay).
- **`meta`**: en qué página estás, cuántas hay, cuántos resultados en total. La app de Vue lo usará para los botones «Anterior / Siguiente».

**✅ Punto de control:** el organizador sale **sin email**; cada actividad trae `category`, `organizer`, `available_spots` y `links`; el listado conserva `data`, `links` y `meta`.

### 10.5. Paso 4 · Filtros, `per_page` y categorías

**Filtros por la URL.** `GET /api/v1/activities?search=git&category=taller&per_page=5`:

```php
public function index(Request $request): AnonymousResourceCollection
{
    $activities = Activity::query()
        ->with(['category', 'organizer'])
        ->withCount('attendees')
        ->when($request->query('search'), fn ($query, $search) => $query->search($search))
        ->when($request->query('category'), fn ($query, $slug) => $query->whereRelation('category', 'slug', $slug))
        ->upcoming()
        ->orderBy('starts_at')
        ->paginate(self::perPage($request))
        ->withQueryString();   // los filtros siguen en links.next

    return ActivityResource::collection($activities);
}
```

- **`when($valor, $callback)`**: solo filtra si el parámetro llega (y le pasa su valor al *callback*).
- **`whereRelation('category', 'slug', $slug)`**: filtra por una columna de la tabla relacionada (genera un `WHERE EXISTS`).
- **`withQueryString()`**: `links.next` conserva `search=git&category=taller`.

**Limitar `per_page`.** Si el cliente pide `?per_page=1000000`, el servidor cargaría **toda la tabla** en memoria. Con muchas peticiones así, se cae: es un pequeño ataque de **denegación de servicio**.

```php
/**
 * Cuántas actividades por página: lo pide el cliente, pero siempre entre 1 y 50.
 */
public static function perPage(Request $request): int
{
    return min(max($request->integer('per_page', 10), 1), 50);
}
```

- `$request->integer('per_page', 10)`: lo lee como número; si no llega, `10`.
- `max(…, 1)`: como mínimo, 1. `min(…, 50)`: como máximo, 50.

> 🧠 **Nunca te fíes de lo que llega en la URL.** Igual que validamos los formularios, en una API se limita todo lo que pueda pedir el cliente.

**Las categorías:**

```bash
php artisan make:controller Api/V1/CategoryController
```

```php
public function index(): AnonymousResourceCollection
{
    return CategoryResource::collection(
        Category::withCount('activities')->orderBy('name')->get()   // sin paginar: son pocas
    );
}
```

```php
// routes/api.php, dentro del grupo v1
Route::get('categories', [V1\CategoryController::class, 'index'])
    ->name('categories.index');
```

Una app puede pintar con ella el **desplegable** de categorías y usar el **`slug`** en `?category=`.

**✅ Punto de control:** `?category=taller` solo trae talleres y `links.next` conserva `category=taller`; `?per_page=1000` devuelve **50** (mira `meta.per_page`); `/categories` trae cada categoría con su `activities_count`.

### 10.6. Reto: las actividades de una categoría

1. **`GET /api/v1/categories/{category:slug}/activities`**: las actividades **futuras** de esa categoría, paginadas y con **la misma estructura** que el listado.
2. Una categoría que no existe → **404** en JSON.
3. Añade las peticiones a `api.http`, también la del 404.

**⭐ Extra · fechas:** filtros `from` y `to` (`YYYY-MM-DD`) en el listado. Una fecha inválida → **422**.

```php
// routes/api.php, dentro del grupo v1
Route::get('categories/{category:slug}/activities', [V1\CategoryController::class, 'activities'])
    ->name('categories.activities');
```

```php
// Api\V1\CategoryController
public function activities(Request $request, Category $category): AnonymousResourceCollection
{
    $activities = $category->activities()
        ->with(['category', 'organizer'])
        ->withCount('attendees')
        ->upcoming()
        ->orderBy('starts_at')
        ->paginate(ActivityController::perPage($request))
        ->withQueryString();

    return ActivityResource::collection($activities);
}
```

- `{category:slug}` busca la categoría por su *slug* (sesión 4); si no existe, **404** en JSON sin escribir nada.
- Reutilizamos `perPage()` del otro controlador: por eso lo hicimos `public static`.

**⭐ Extra.** Al principio de `Api\V1\ActivityController@index`:

```php
$request->validate([
    'from' => ['nullable', 'date_format:Y-m-d'],
    'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
]);
```

Y dos filtros más en la consulta:

```php
->when($request->query('from'), fn ($query, $from) => $query->whereDate('starts_at', '>=', $from))
->when($request->query('to'), fn ($query, $to) => $query->whereDate('starts_at', '<=', $to))
```

En una ruta de la API, si la validación falla Laravel **no redirige** (no hay formulario al que volver): responde **422** con los errores en JSON:

```json
{
  "message": "El campo from debe coincidir con el formato Y-m-d.",
  "errors": { "from": ["El campo from debe coincidir con el formato Y-m-d."] }
}
```

**El `api.http` completo** está en la raíz del repositorio: ping, listado, detalle, 404, filtros, `per_page=1000`, fechas, 422, categorías y el reto.

### 10.7. Tests

`tests/Feature/Api/ActivityApiTest.php` y `tests/Feature/Api/CategoryApiTest.php` usan los métodos `*Json` de los tests, que envían `Accept: application/json`:

```php
$this->getJson(route('api.v1.activities.show', $activity))
    ->assertOk()
    ->assertJsonPath('data.organizer', ['id' => $organizer->id, 'name' => $organizer->name])
    ->assertJsonPath('data.available_spots', 13)
    ->assertJsonMissingPath('data.user_id')
    ->assertDontSee('lucia@activate.test');   // ¡el email no sale!

$this->getJson('/api/v1/activities?from=31-12-2026')
    ->assertUnprocessable()                   // 422
    ->assertJsonValidationErrors('from');
```

```bash
php artisan test
```

### ✅ Comprueba la sesión 12

| Petición | Esperado |
|---|---|
| `GET /api/ping` | **200** · `{"pong": true, …}` |
| `GET /api/no-existe` | **404** · `{"message": …}` en JSON |
| `GET /api/v1/activities` | `data` (10), `links`, `meta`; solo actividades futuras |
| `GET /api/v1/activities/1` | Una actividad, organizador **sin email** |
| `GET /api/v1/activities/99999` | **404** en JSON |
| `GET /api/v1/activities?search=git&category=taller` | Solo talleres de Git; `links.next` conserva los filtros |
| `GET /api/v1/activities?per_page=1000` | `meta.per_page` = **50** |
| `GET /api/v1/activities?from=31-12-2026` | **422** con `errors.from` |
| `GET /api/v1/categories` | Categorías con `activities_count` |
| `GET /api/v1/categories/taller/activities` | Lo mismo que `?category=taller` |
| `GET /api/v1/categories/no-existe/activities` | **404** en JSON |

**Lo que hemos construido:**

| Pieza | Para qué |
|---|---|
| `routes/api.php` | Rutas que empiezan por `/api`, sin sesión ni CSRF |
| Grupo `v1` | Poder cambiar la API sin romper a quien ya la usa |
| ***API Resources*** | Decidir **qué** sale y **cómo**: el contrato |
| `api.http` | Probar y documentar la API |

> 💡 `install:api` avisa: *«Please add the `HasApiTokens` trait to your User model»*. No hace falta todavía: es para el *login* de la API con *tokens*, en la sesión 13 (Sanctum).

Compara: `git diff sesion-09 sesion-12`.

---

## A. Chuleta de comandos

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
php artisan make:controller NombreController --resource --model=Nombre   # los 7 métodos de un recurso
php artisan make:request StoreNombreRequest                              # Form Request
php artisan make:migration add_campo_to_tabla_table                      # modificar una tabla existente
php artisan make:policy NombrePolicy --model=Nombre                      # reglas de autorización de un modelo
php artisan make:middleware NombreMiddleware                             # middleware propio
php artisan install:api                                                  # routes/api.php + Sanctum
php artisan make:controller Api/V1/NombreController --api --model=Nombre # controlador de API (sin create/edit)
php artisan make:resource NombreResource                                 # API Resource (modelo → JSON)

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
php artisan route:list --name=activities   # solo las rutas cuyo nombre contiene "activities"
php artisan route:list -v                  # muestra también los middleware de cada ruta
php artisan route:list --path=admin        # solo las rutas cuya URL contiene "admin"
php artisan route:list --path=api          # solo las rutas de la API
php artisan optimize:clear              # limpia cachés (config, rutas, vistas)

# Idiomas (paquete laravel-lang/common)
php artisan lang:add es                 # añade las traducciones al castellano
php artisan lang:update                 # actualiza las traducciones instaladas

# Tests
php artisan test

# Probar la API desde la terminal (en PowerShell, curl.exe)
curl.exe -i -H "Accept: application/json" http://activate.test/api/v1/activities
```

---

## B. Problemas frecuentes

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
| `419 Page Expired` al enviar un formulario | Falta `@csrf` dentro del `<form>` (también en los de borrar y en el de salir), o la sesión caducó: recarga la página del formulario. |
| `/activities/create` da 404 | La ruta `/activities/{activity}` está antes que `/activities/create`. Pon `create` primero (ver 6.2). Con `Route::resource` (sesión 7) no pasa. |
| `The POST method is not supported for route ...` | El `action` del formulario apunta a una ruta que solo acepta `GET`. Revisa `route('...store')` y que exista la ruta `Route::post`. |
| El formulario aparece vacío después de un error | Falta `value="{{ old('campo') }}"` (o `{{ old('campo') }}` dentro del `<textarea>`). |
| Los errores de validación salen en inglés | Instala las traducciones (`composer require laravel-lang/common --dev` y `php artisan lang:add es`) y comprueba `APP_LOCALE=es`. |
| Un campo se valida pero no se guarda | No está en el `#[Fillable]` del modelo, o lo quitaste del array antes de `create()`. |
| `404` al publicar una actividad (sesiones 6 y 7) | No existe el usuario `demo@activate.test`: ejecuta `php artisan migrate:fresh --seed`. Desde la sesión 8 organiza el usuario de la sesión. |
| Un cambio en `.env` o en rutas no se aplica | `php artisan optimize:clear` y reinicia `php artisan serve`. |
| `The POST method is not supported for route activities/5` | Falta `@method('PUT')` o `@method('DELETE')` en el formulario. |
| **403** · *This action is unauthorized* | `authorize()` de la *Form Request* devuelve `false`. |
| Al editar, la fecha aparece vacía | Falta `->format('Y-m-d\TH:i')`: `datetime-local` no acepta otro formato. |
| `Call to a member function format() on null` en `create` | Usa `?->format(...)`: en una actividad nueva `starts_at` es `null`. |
| `Undefined variable $activity` en `create` | Pasa `'activity' => new Activity` desde `create()`. |
| `Integrity constraint violation` al borrar una actividad | La clave foránea de `activity_user` es `restrictOnDelete()`. Ver [7.3](#73-las-inscripciones-se-borran-con-la-actividad). |
| En `ContactMessageController` llega un modelo vacío | La variable debe llamarse `$contactMessage` (parámetro `{contact_message}`). |
| `Route [login] not defined` | El middleware `auth` redirige a la ruta llamada **`login`**: falta `->name('login')`. |
| Me registro, pero no sale mi nombre | Falta `Auth::login($user)` en `RegisterController@store`. |
| «La confirmación no coincide» siempre | El segundo campo debe llamarse exactamente **`password_confirmation`**. |
| El login siempre falla con un usuario creado en HeidiSQL | Su contraseña está en texto plano. Créalo con el registro, el *seeder* o la *factory*. |
| `The GET method is not supported for route logout` | El logout es un **formulario POST** con `@csrf`, no un enlace. |
| `Call to a member function organizedActivities() on null` | La ruta `store` no tiene el middleware `auth`. |
| Tras entrar, vuelve al login en bucle | `APP_URL` no coincide con la URL que usas (p. ej. `http://activate.test`). |
| «Recordarme» hace que el login falle siempre | `remember` va como **2.º parámetro** de `Auth::attempt()`, no dentro de `$credentials`. |
| Siempre 403, incluso en tu propia actividad | Tipos distintos en `===`: compruébalo con `dd($user->id, $activity->user_id)`. |
| La *policy* no se aplica (todo permitido) | Falta `Gate::authorize()`, o el nombre / *namespace* está mal: `App\Policies\ActivityPolicy`. |
| Quien no es administración ya no puede editar **nada** | `before()` devuelve `false` en vez de `null`. |
| `Call to undefined method …::authorize()` | `$this->authorize()` ya no existe en los controladores: usa `Gate::authorize()`. |
| La *Form Request* de edición deja pasar a cualquiera | Falta sobrescribir `authorize()` en `UpdateActivityRequest`. |
| `Target class [admin] does not exist` | Falta el alias del middleware en `bootstrap/app.php`. |
| Invitado en `/admin`: 403 en vez del login | El orden debe ser `['auth', 'admin']`. |
| `Route [contact-messages.index] not defined` | Dentro del grupo se llama `admin.contact-messages.index`. |
| `Return value must be of type bool, null returned` en un *gate* | `is_admin` vale `null` en un usuario recién creado: añade `'is_admin' => false` a `$attributes` en `User`. |
| `/api/...` da 404 en HTML | Falta `php artisan install:api` (o la línea `api:` en `bootstrap/app.php`). |
| `install:api` falla con `composer-runtime-api ^2.2` | Composer demasiado antiguo: `composer self-update`, o usa el de Laragon (ver [10.2](#102-paso-1--preparar-la-api)). |
| Un error de la API sale en HTML | Falta `shouldRenderJsonWhen(...)` en `bootstrap/app.php` o la cabecera `Accept: application/json`. |
| `Route [api.v1.activities.show] not defined` | Falta `->name('api.v1.')` en el grupo. |
| El JSON no trae `category` u `organizer` | `whenLoaded`: falta `with(...)` o `load(...)`. |
| No sale `available_spots` | `whenCounted`: falta `withCount('attendees')` o `loadCount(...)`. |
| Sale el email del organizador | Se devuelve el modelo tal cual, o falta `UserResource`. |
| PowerShell: `no se puede enlazar el parámetro 'Headers'` | Usa `curl.exe`, no `curl`. |
| `á` en vez de `á` en el JSON | Es JSON válido: los clientes lo leen bien. |

---

## C. Glosario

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

- **CRUD**: *Create, Read, Update, Delete*; las cuatro operaciones básicas sobre un recurso.
- **REST**: convención en la que la URL indica el recurso y el verbo HTTP la operación.
- **Method spoofing**: enviar PUT/PATCH/DELETE desde HTML con un POST y un campo oculto `_method`.
- **Controlador de recurso**: controlador con las 7 acciones estándar (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).
- **Form Request**: clase que agrupa la autorización y las reglas de validación de una petición.
- **Query scope**: trozo de consulta con nombre definido en el modelo (`ContactMessage::unread()`).
- **Autenticación**: comprobar **quién** es el usuario (registro, login).
- **Sesión**: datos que el servidor guarda entre peticiones de un mismo navegador, identificado por una cookie.
- **Hash**: resultado de cifrar una contraseña en un solo sentido (bcrypt); se comprueba, pero no se descifra.
- **Middleware**: «portero» que se ejecuta antes que el controlador y decide si la petición pasa (`auth`, `guest`).
- **Fijación de sesión**: ataque que reutiliza un id de sesión conocido; se evita con `session()->regenerate()`.
- **Enumeración de usuarios**: averiguar quién tiene cuenta a partir de mensajes de error demasiado concretos.
- **Autorización**: comprobar qué **puede hacer** un usuario ya identificado.
- **403 Forbidden**: respuesta HTTP «sé quién eres, pero esto no puedes hacerlo».
- **IDOR**: acceder a recursos ajenos cambiando el id de la URL.
- **Policy**: clase con las reglas de autorización de un modelo (`ActivityPolicy`).
- **Gate**: permiso suelto, sin modelo, definido con `Gate::define()`.
- **Alias de middleware**: nombre corto (`admin`) con el que se usa un middleware en las rutas.
- **Grupo de rutas**: varias rutas que comparten middleware, prefijo de URL o prefijo de nombre.
- **API**: interfaz para que otros programas usen la aplicación; devuelve datos (JSON), no páginas.
- **JSON**: formato de texto para intercambiar datos (`{"clave": "valor"}`).
- **Código de estado**: número de la respuesta HTTP que resume qué ha pasado (200, 404, 422…).
- **Versionado de API**: prefijo `/v1` para poder cambiar la API sin romper a los clientes existentes.
- **API Resource**: clase que transforma un modelo en el JSON que se publica (el contrato de la API).
- **Minimización de datos**: publicar solo los datos personales imprescindibles (RGPD).
- **Denegación de servicio (DoS)**: dejar un servidor sin recursos con peticiones costosas o masivas.

---

📚 Para seguir aprendiendo: [documentación oficial de Laravel](https://laravel.com/docs) · [Laravel Learn](https://laravel.com/learn) · [Laracasts](https://laracasts.com).
