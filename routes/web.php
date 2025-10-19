<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Laravel MongoDB API',
        'version' => '1.0.0',
        'endpoints' => [
            'auth' => '/api/auth/*'
        ],
        'documentation' => [
            'swagger' => '/swagger.html',
            'swagger_json' => '/swagger.json'
        ]
    ]);
});

Route::get('/swagger', function () {
    return redirect('/swagger.html');
});
