<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API is working!',
        'data' => [
            'roles' => \App\Models\Role::count(),
            'users' => \App\Models\User::count(),
            'voyages' => \App\Models\Voyage::count()
        ]
    ]);
});
