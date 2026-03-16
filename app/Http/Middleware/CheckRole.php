<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
  //->middleware('role:admin') -> $role = 'admin
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {//verifier si l'utilisateur est connecter

    if (!Auth::check()) {
        return redirect()->route("login");
    }
    //verifier si l'utilisateur a le bon role
    if (Auth::user()->role !== $role) {
       // abort(403) retourne une page "Acces interdit" avec le code HTTP 403
           abort(403, 'Acces refuse : vous n\'etes pas autorise.');
        }
    
        return $next($request);
    }
}
