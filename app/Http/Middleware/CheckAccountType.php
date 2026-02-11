<?php

namespace App\Http\Middleware;

use App\Helpers\Constant;
use Closure;
use Illuminate\Http\Request;

class CheckAccountType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next , $type)
    {
        $user = auth()->user();

        if ($type == 'user' && $user->account_type == 1) {
            return $next($request);
        } elseif ($type == 'agent' && $user->account_type == 2) {
            return $next($request);
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }
}
