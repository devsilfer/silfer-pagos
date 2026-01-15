<?php

namespace App\Http\Middleware;

use App\Http\Controllers\PermissionController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ModulePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $module_id): Response
    {
        $objeto = new PermissionController();

        $result = $objeto->checkModulePermission($module_id);
        // Verifica si la página está habilitada
        // if ($result[0]->estado === '1') {
        if (count($result) > 0) {
            $response = $next($request);
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Cache-Control', 'post-check=0, pre-check=0', false);
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            return  $response;
        } else {
            $ruta = 'home'; // Redirige a la página de inicio
        }

        return redirect()->route($ruta);;
    }
}
