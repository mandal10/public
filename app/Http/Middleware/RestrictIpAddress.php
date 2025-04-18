<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Trait\StatusTrait;

class RestrictIpAddress
{
    use StatusTrait;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

     protected $allowedIps = [
        '123.456.789.000', 
        '111.222.333.444',  
        '182.77.61.22',
    ];
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array($request->ip(), $this->allowedIps)) {
            return response()->json([
                'status_code' => $this->unauthorized_code,
                'status'      => $this->unauthorized,
                'message'     => 'Unauthorized access.'
            ],$this->unauthorized_code);  
            
        }

        return $next($request);
    }
}
