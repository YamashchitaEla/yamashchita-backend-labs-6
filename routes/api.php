<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriberController;

// Для GET-запиту (читання підписників)
Route::get('/subscribers', [SubscriberController::class, 'index'])
    ->middleware(['auth:keycloak', 'role:SubscriberApiViewer']);

// Для POST-запиту (створення підписника)
Route::post('/subscribers', [SubscriberController::class, 'store'])
    ->middleware(['auth:keycloak', 'role:SubscriberApiWriter']);


Route::get('/test-role', function () {
    $token = 'eyJhbGciOiJSUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICJlTXQ3T2FZdDAtRjVZR1NIWkFBRXdzcGlPZzlCU045OC15LXVWdFJNbFZZIn0.eyJleHAiOjE3NzQ3NDI2ODEsImlhdCI6MTc3NDc0MjM4MSwiYXV0aF90aW1lIjoxNzc0NzQwNTYzLCJqdGkiOiJvbnJ0cnQ6Y2NjYzcwYzItNDA3Zi1lMDMxLTM5NmEtZWZiOTNjMWU0NTUzIiwiaXNzIjoiaHR0cDovLzEyNy4wLjAuMTo4MDgwL3JlYWxtcy9SaWthZW56aGVsYSIsImF1ZCI6InByb2R1Y3RzLWFwcCIsInN1YiI6ImI1MDdlNWU0LTIyZGEtNDU1MS1hZjFkLTc2MDIyZWQwMGFmNCIsInR5cCI6IkJlYXJlciIsImF6cCI6InN1YnNjcmliZXItYXBwIiwic2lkIjoieDc3eEhhN2NoeVV3VC1kbzlienB2OVg5IiwiYWNyIjoiMSIsImFsbG93ZWQtb3JpZ2lucyI6WyIvKiJdLCJyZXNvdXJjZV9hY2Nlc3MiOnsic3Vic2NyaWJlci1hcHAiOnsicm9sZXMiOlsiU3Vic2NyaWJlckFwaVZpZXdlciJdfSwicHJvZHVjdHMtYXBwIjp7InJvbGVzIjpbIlByb2R1Y3RzQXBpVmlld2VyIl19fSwic2NvcGUiOiJlbWFpbCBwcm9maWxlIiwiZW1haWxfdmVyaWZpZWQiOmZhbHNlLCJuYW1lIjoiVmlld2VyIFRlc3QiLCJwcmVmZXJyZWRfdXNlcm5hbWUiOiJ2aWV3ZXIiLCJnaXZlbl9uYW1lIjoiVmlld2VyIiwiZmFtaWx5X25hbWUiOiJUZXN0IiwiZW1haWwiOiJ2aWV3ZXJAZ21haWwuY29tIn0.YVcPTDr2Yzi9bawE5XQedt63jDml7aaDbXoL-IDdX2XYtaibLGnAdVsSSxMmDMa5QimVptQG-quj6xr4etFCRnNxoe4xdiR4TV6qkGfhvNtH2JloHYPvBy3pZDqb-Q9g2tTIek74UZYMYUSRW82EF74EZW-RSzPhtMx3YfWINIOJ0KFMCmw1FFtM60JzXKtm5RBHgFzry-BsQZX3VjtNlGc1teFPsps1PlPOvENlYo-ojbtBES-CmPRvxknfIK2SY9McCvmI-GGIkCHtsFAjRtnmRvKD-8heDPky6QqqQc24BZtF3wtOjbOpnyCDgtu3znapgl-47Wk8Ux9kvTwuOA'; // той самий JWT
    $publicKey = trim(env('KEYCLOAK_REALM_PUBLIC_KEY'));
    $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($publicKey, 'RS256'));

    $clientId = 'subscriber-app';
    $clientRoles = $decoded->resource_access->{$clientId}->roles ?? [];

    return response()->json([
        'roles' => $clientRoles
    ]);
});