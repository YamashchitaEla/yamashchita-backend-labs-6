<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Імпортуємо класи з пакету firebase/php-jwt
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class CheckClientRole
{
    public function handle(Request $request, Closure $next, $role){
        $token = $request->bearerToken(); // отримуємо токен із Authorization: Bearer <token>
        if (!$token) return response()->json(['error' => 'Forbidden'], 403);

        $raw = trim(env('KEYCLOAK_REALM_PUBLIC_KEY'));

        $publicKey = "-----BEGIN PUBLIC KEY-----\n"
            . wordwrap($raw, 64, "\n", true)
            . "\n-----END PUBLIC KEY-----";

        try {
            $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid token', 'message' => $e->getMessage()], 403);
        }

        $clientId = 'subscriber-app';
        $clientRoles = $decoded->resource_access->{$clientId}->roles ?? [];

        if (!in_array($role, $clientRoles)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $request->attributes->set('decoded_token', $decoded);
        return $next($request);
    }
}