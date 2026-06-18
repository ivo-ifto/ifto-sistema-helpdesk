<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Hash;

class Autenticacao
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /*
        $hashString = explode('|', $request->bearerToken());
        $hash =  hash('sha256',$hashString[1]);
        $token = \DB::table('personal_access_tokens')->where('token', $hash)->first();
        */
        $token = "123";
        
        if($token)
        {
            return $next($request);
        }else
        {
            return response()->json(['message' => 'Acesso não autorizado'], 401);
        }
    }
}