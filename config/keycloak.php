<?php


return [

    'realm_public_key' => trim(str_replace("\\n", "\n", env('KEYCLOAK_REALM_PUBLIC_KEY'))),

    'client_id' => env('KEYCLOAK_CLIENT_ID'),

    'client_secret' => env('KEYCLOAK_CLIENT_SECRET'),

    'realm' => env('KEYCLOAK_REALM'),

    'base_url' => env('KEYCLOAK_BASE_URL'),

    'token_encryption_algorithm' => 'RS256',

    'leeway' => 60,

    'token_principal_attribute' => 'preferred_username',

    'load_user_from_database' => false,

    'user_provider_credential' => 'preferred_username',

    'ignore_resources_validation' => true,

    'allowed_resources' => env('KEYCLOAK_CLIENT_ID'),

    'append_decoded_token' => true,

    'input_key' => null,
];