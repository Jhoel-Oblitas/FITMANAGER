|<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Firebase Project Configuration
    |--------------------------------------------------------------------------
    |
    | FitManager integra Firebase para sincronización en tiempo real de
    | asistencias, rutinas y progreso de ejercicios.
    |
    */

    'project_id' => env('FIREBASE_PROJECT_ID', 'fitmanager'),
    'api_key' => env('FIREBASE_API_KEY', ''),
    'auth_domain' => env('FIREBASE_AUTH_DOMAIN', ''),
    'database_url' => env('FIREBASE_DATABASE_URL', ''),
    'storage_bucket' => env('FIREBASE_STORAGE_BUCKET', ''),
    'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID', ''),
    'app_id' => env('FIREBASE_APP_ID', ''),
    'measurement_id' => env('FIREBASE_MEASUREMENT_ID', ''),

    // Clave secreta o token para escribir en Firebase Realtime Database REST API
    'database_secret' => env('FIREBASE_DATABASE_SECRET', ''),

    // Ruta al archivo de credenciales de la cuenta de servicio (serviceAccount.json)
    'credentials_file' => env('FIREBASE_CREDENTIALS', storage_path('app/firebase/serviceAccountKey.json')),
];
