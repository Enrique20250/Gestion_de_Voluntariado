<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false], 200);
        }

        $user = $request->user();

        if ($user->tipo_usuario === 'voluntario') {
            return redirect()->route('voluntario.inicio');
        }

        if ($user->tipo_usuario === 'coordinador') {
            return redirect()->route('coordinador.inicio');
        }

        return redirect('/');
    }
}
