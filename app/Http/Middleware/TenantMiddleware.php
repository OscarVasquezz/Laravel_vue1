<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantMiddleware
{
    /**
     * Detecta el tenant según el prefijo de la ruta y cambia la conexión.
     *
     * Ej: /empresa1/login -> tenant1
     */
    public function handle($request, Closure $next)
    {
        $path = $request->path(); // ejemplo: empresa1/login
        $segments = explode('/', $path);
        $tenantPrefix = $segments[0] ?? null;

        if ($tenantPrefix === 'empresa1') {
            Config::set('database.default', 'tenant1');
            DB::purge('tenant1');
        } elseif ($tenantPrefix === 'empresa2') {
            Config::set('database.default', 'tenant2');
            DB::purge('tenant2');
        } else {
            abort(403, 'Tenant no válido');
        }

        return $next($request);
    }
}
