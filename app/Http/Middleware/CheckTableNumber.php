<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTableNumber
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Route yang boleh tanpa table_number
        $allowedRoutes = [
            'product.scan',
            'product.scan.store',
            'product.scan.table'
        ];

        if (!in_array($request->route()->getName(), $allowedRoutes)) {
            if (!$request->session()->has('table_number')) {
                return redirect()->route('product.scan');
            }
        }

        return $next($request);
    }

}
