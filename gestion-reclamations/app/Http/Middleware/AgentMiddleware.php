<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && (Auth::user()->isAgent() || Auth::user()->isAdmin())) {
            return $next($request);
        }
        
        return redirect('/dashboard')->with('error', 'Accès non autorisé.');
    }
}
