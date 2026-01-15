<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactController;

Route::group(['middleware' => ['check.session', 'user.status', 'module.permission:2']], function () {

    // CRM
    Route::get('/crm/contacts', [ContactController::class, 'index'])->name('crm.contacts.index')->middleware('sidebar.modules');
    Route::get('/crm/contacts/list_person', [ContactController::class, 'list_person']);
    Route::get('/crm/contacts/list_company', [ContactController::class, 'list_company']);
    Route::post('/crm/contacts/store', [ContactController::class, 'store']);
    Route::post('/crm/contacts/update/{id}', [ContactController::class, 'update']);
    Route::delete('/crm/contacts/destroy/{id}', [ContactController::class, 'destroy']);
});
