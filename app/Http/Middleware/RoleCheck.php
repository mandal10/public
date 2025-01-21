<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,$role)
    {
         $role = Role::where(['name' => $role])->first();
        if(Auth::check() && Auth::user()->role_id == (string)$role->id && Auth::user()->status == 1)
        {
            return $next($request);
        }
        $notification = [
            'message' => "Unauthorized access",
            'alert-type' => 'error'
        ];
        // return response()->json(['message' => 'Unauthorized'],403);
        return redirect()->back()->with($notification,403);
    }
}
