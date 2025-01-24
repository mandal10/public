<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Trait\StatusTrait;

class AuthenticateApi
{
    use StatusTrait;

    /**
     * Handle an incoming request.
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('api')->check()) {
            return $next($request);
        }else{
            return response()->json([
                                        'status_code' => $this->unauthorized_code,
                                        'status'      => $this->unauthorized,
                                        'message'     => 'Unauthorized access.'
                                    ],$this->unauthorized_code);  
        }

    }
}
