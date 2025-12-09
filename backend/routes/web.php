<?php

use Illuminate\Support\Facades\Route;
use App\Domains\HumanResources\Controllers\UserManagementController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/users', [UserManagementController::class, 'index']);
