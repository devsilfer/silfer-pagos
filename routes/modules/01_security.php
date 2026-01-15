<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;

Route::group(['middleware' => ['check.session', 'user.status','module.permission:1']], function () {

// USERS
Route::get('/security/users', [UserController::class, 'index'])->name('security.users.index')->middleware('sidebar.modules');
Route::get('/security/users/list', [UserController::class, 'list']);
Route::post('/security/users/store', [UserController::class, 'store']);
Route::post('/security/users/update/{id}', [UserController::class, 'update']);
Route::delete('/security/users/destroy/{id}', [UserController::class, 'destroy']);
Route::get('/security/users/viewLoadPhoto/{iduser}', [UserController::class, 'viewLoadFile']);

// ROLES
Route::get('/security/roles', [RoleController::class, 'index'])->name('security.roles.index')->middleware('sidebar.modules');
Route::get('/security/roles/list', [RoleController::class, 'list']);
Route::post('/security/roles/store', [RoleController::class, 'store']);
Route::post('/security/roles/update/{id}', [RoleController::class, 'update']);
Route::delete('/security/roles/destroy/{id}', [RoleController::class, 'destroy']);

// PERMISSIONS
Route::get('/security/permissions', [PermissionController::class, 'index'])->name('security.permissions.index')->middleware('sidebar.modules');
Route::get('/security/permissions/list', [PermissionController::class, 'list']);
Route::post('/security/permissions/update/{id}', [PermissionController::class, 'update']);
});