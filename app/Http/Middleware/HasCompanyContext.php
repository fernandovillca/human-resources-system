<?php

namespace App\Http\Middleware;

use App\Traits\WithToast;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class HasCompanyContext
{
    use WithToast;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('company_id')) {
            return $next($request);
        }

        $this->toastError('No se ha seleccionado una compañía. Por favor, selecciona una compañía para continuar.');
        return redirect(URL::previous());
    }
}
