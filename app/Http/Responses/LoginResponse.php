<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        $userRole = Auth::user()->role;

        if ($userRole === 'docente') {
            return redirect()->route('dashboard.docente');
        }

        if ($userRole === 'alumno') {
            return redirect()->route('dashboard.alumno');
        }

        // Un fallback por si acaso, aunque no debería ser necesario
        return redirect()->intended(config('fortify.home'));
    }
}