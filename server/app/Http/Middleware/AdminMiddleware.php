<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->user()?->role!==UserRole::ADMIN){
            return response()->json([
                'status'=>'error',
                'message'=>'Forbideen'
            ],403);
        }
        return $next($request);
    }
}
