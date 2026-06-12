<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Bloquer l'accès si l'utilisateur n'est pas admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'message' => 'Accès refusé. Cette section est réservée aux administrateurs.',
            ], 403);
        }

        return $next($request);
    }
}
