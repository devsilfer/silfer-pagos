<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CareerController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\InvestigationTypeController;
use App\Http\Controllers\ProjectTypeController;
use App\Http\Controllers\InstitutionTypeController;
use App\Http\Controllers\PaymentTagController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\PaymentTypeController;
use App\Http\Controllers\ContactMeanController;
use App\Http\Controllers\ServiceStatusController;


Route::group(['middleware' => ['check.session', 'user.status', 'module.permission:5']], function () {

    // CAREERS
    Route::get('/configuration/careers', [CareerController::class, 'index'])->name('configuration.careers.index')->middleware('sidebar.modules');
    Route::get('/configuration/careers/list', [CareerController::class, 'list']);
    Route::post('/configuration/careers/store', [CareerController::class, 'store']);
    Route::post('/configuration/careers/update/{id}', [CareerController::class, 'update']);
    Route::delete('/configuration/careers/destroy/{id}', [CareerController::class, 'destroy']);

    // DEGREES
    Route::get('/configuration/degrees', [DegreeController::class, 'index'])->name('configuration.degrees.index')->middleware('sidebar.modules');
    Route::get('/configuration/degrees/list', [DegreeController::class, 'list']);
    Route::post('/configuration/degrees/store', [DegreeController::class, 'store']);
    Route::post('/configuration/degrees/update/{id}', [DegreeController::class, 'update']);
    Route::delete('/configuration/degrees/destroy/{id}', [DegreeController::class, 'destroy']);

    // CURRENCIES
    Route::get('/configuration/currencies', [CurrencyController::class, 'index'])->name('configuration.currencies.index')->middleware('sidebar.modules');
    Route::get('/configuration/currencies/list', [CurrencyController::class, 'list']);
    Route::post('/configuration/currencies/store', [CurrencyController::class, 'store']);
    Route::post('/configuration/currencies/update/{id}', [CurrencyController::class, 'update']);
    Route::delete('/configuration/currencies/destroy/{id}', [CurrencyController::class, 'destroy']);

    // INVESTIGATION_TYPES
    Route::get('/configuration/investigation_types', [InvestigationTypeController::class, 'index'])->name('configuration.investigation_types.index')->middleware('sidebar.modules');
    Route::get('/configuration/investigation_types/list', [InvestigationTypeController::class, 'list']);
    Route::post('/configuration/investigation_types/store', [InvestigationTypeController::class, 'store']);
    Route::post('/configuration/investigation_types/update/{id}', [InvestigationTypeController::class, 'update']);
    Route::delete('/configuration/investigation_types/destroy/{id}', [InvestigationTypeController::class, 'destroy']);

    // PROJECT_TYPES
    Route::get('/configuration/project_types', [ProjectTypeController::class, 'index'])->name('configuration.project_types.index')->middleware('sidebar.modules');
    Route::get('/configuration/project_types/list', [ProjectTypeController::class, 'list']);
    Route::post('/configuration/project_types/store', [ProjectTypeController::class, 'store']);
    Route::post('/configuration/project_types/update/{id}', [ProjectTypeController::class, 'update']);
    Route::delete('/configuration/project_types/destroy/{id}', [ProjectTypeController::class, 'destroy']);

    // INSTITUTION_TYPES
    Route::get('/configuration/institution_types', [InstitutionTypeController::class, 'index'])->name('configuration.institution_types.index')->middleware('sidebar.modules');
    Route::get('/configuration/institution_types/list', [InstitutionTypeController::class, 'list']);
    Route::post('/configuration/institution_types/store', [InstitutionTypeController::class, 'store']);
    Route::post('/configuration/institution_types/update/{id}', [InstitutionTypeController::class, 'update']);
    Route::delete('/configuration/institution_types/destroy/{id}', [InstitutionTypeController::class, 'destroy']);

    // PAYMENT_TAGS
    Route::get('/configuration/payment_tags', [PaymentTagController::class, 'index'])->name('configuration.payment_tags.index')->middleware('sidebar.modules');
    Route::get('/configuration/payment_tags/list', [PaymentTagController::class, 'list']);
    Route::post('/configuration/payment_tags/store', [PaymentTagController::class, 'store']);
    Route::post('/configuration/payment_tags/update/{id}', [PaymentTagController::class, 'update']);
    Route::delete('/configuration/payment_tags/destroy/{id}', [PaymentTagController::class, 'destroy']);

    // INSTITUTIONS
    Route::get('/configuration/institutions', [InstitutionController::class, 'index'])->name('configuration.institutions.index')->middleware('sidebar.modules');
    Route::get('/configuration/institutions/list', [InstitutionController::class, 'list']);
    Route::post('/configuration/institutions/store', [InstitutionController::class, 'store']);
    Route::post('/configuration/institutions/update/{id}', [InstitutionController::class, 'update']);
    Route::delete('/configuration/institutions/destroy/{id}', [InstitutionController::class, 'destroy']);

    // PAYMENT_TYPES
    Route::get('/configuration/payment_types', [PaymentTypeController::class, 'index'])->name('configuration.payment_types.index')->middleware('sidebar.modules');
    Route::get('/configuration/payment_types/list', [PaymentTypeController::class, 'list']);
    Route::post('/configuration/payment_types/store', [PaymentTypeController::class, 'store']);
    Route::post('/configuration/payment_types/update/{id}', [PaymentTypeController::class, 'update']);
    Route::delete('/configuration/payment_types/destroy/{id}', [PaymentTypeController::class, 'destroy']);

    // CONTACT_MEANS
    Route::get('/configuration/contact_means', [ContactMeancontroller::class, 'index'])->name('configuration.contact_means.index')->middleware('sidebar.modules');
    Route::get('/configuration/contact_means/list', [ContactMeancontroller::class, 'list']);
    Route::post('/configuration/contact_means/store', [ContactMeancontroller::class, 'store']);
    Route::post('/configuration/contact_means/update/{id}', [ContactMeancontroller::class, 'update']);
    Route::delete('/configuration/contact_means/destroy/{id}', [ContactMeancontroller::class, 'destroy']);

    // SERVICE_STATUSES
    Route::get('/configuration/service_statuses', [ServiceStatusController::class, 'index'])->name('configuration.service_statuses.index')->middleware('sidebar.modules');
    Route::get('/configuration/service_statuses/list', [ServiceStatusController::class, 'list']);
    Route::post('/configuration/service_statuses/store', [ServiceStatusController::class, 'store']);
    Route::post('/configuration/service_statuses/update/{id}', [ServiceStatusController::class, 'update']);
    Route::delete('/configuration/service_statuses/destroy/{id}', [ServiceStatusController::class, 'destroy']);
});
