<?php

namespace App\Providers;

use App\Http\Controllers\sidebar\SidebarController;
use Illuminate\Support\ServiceProvider;

class SidebarServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    public function getModulePermission(): void
    {
        view()->composer('sidebar', function ($view) {
            // Realiza la consulta y pasa los resultados a la vista
            $objeto = new SidebarController();
            $sidebarData = $objeto->getModulePermissions();
            $view->with('sidebarData', $sidebarData);
        });
    }
}
