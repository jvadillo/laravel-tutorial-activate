<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // En desarrollo, un N+1 lanza una excepción
        Model::preventLazyLoading(! app()->isProduction());
        Paginator::defaultView('pagination::bootstrap-4');

        // Gate: un permiso suelto, sin modelo. Se usa con @can('access-admin') en el menú.
        // Ojo: ocultar el enlace no protege /admin; lo protege el middleware admin.
        Gate::define('access-admin', fn (User $user): bool => $user->is_admin);
    }
}
