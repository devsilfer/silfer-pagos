<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InvestigationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\reportes\InvestigationRController;

Route::group(['middleware' => ['check.session', 'user.status', 'module.permission:3']], function () {

    // SERVICES
    Route::get('/investigation/services', [InvestigationController::class, 'index'])->name('investigation.services.index')->middleware('sidebar.modules');
    Route::post('/investigation/services/list', [InvestigationController::class, 'list']);
    Route::post('/investigation/services/store', [InvestigationController::class, 'store']);
    Route::post('/investigation/services/update/{id}', [InvestigationController::class, 'update']);
    Route::get('/contract/{id}', [InvestigationController::class, 'viewFile']);
    Route::delete('/investigation/services/destroy/{id}', [InvestigationController::class, 'destroy']);


    // PAYMENTS
    Route::get('/investigation/payments', [PaymentController::class, 'investigation_index'])->name('investigation.payments.index')->middleware('sidebar.modules');
    Route::post('/investigation/payments/list', [PaymentController::class, 'investigation_list']);
    Route::post('/investigation/payments/store', [PaymentController::class, 'investigation_store']);
    Route::post('/investigation/payments/update/{id}', [PaymentController::class, 'investigation_update']);
    Route::delete('/investigation/payments/destroy/{id}', [PaymentController::class, 'investigation_destroy']);
    Route::get('/voucherPago/{id}', [PaymentController::class, 'viewFile']);
    Route::get('/devolucionPago/{id}', [PaymentController::class, 'viewFile2']);
    Route::get('/investigation/payments/get_info/{id}', [PaymentController::class, 'investigation_get_info']);


    // PAYOUTS
    Route::get('/investigation/payouts', [PayoutController::class, 'investigation_index'])->name('investigation.payouts.index')->middleware('sidebar.modules');
    Route::post('/investigation/payouts/list', [PayoutController::class, 'investigation_list']);
    Route::post('/investigation/payouts/store', [PayoutController::class, 'investigation_store']);
    Route::post('/investigation/payouts/update/{id}', [PayoutController::class, 'investigation_update']);
    Route::delete('/investigation/payouts/destroy/{id}', [PayoutController::class, 'investigation_destroy']);
    Route::get('/voucherGasto/{id}', [PayoutController::class, 'viewFile']);

    // REPORTS
    Route::get('/investigation/reports', [InvestigationRController::class, 'index'])->name('investigation.reports.index')->middleware('sidebar.modules');
    Route::get('/investigation/total_investigations/{year}/{month1}/{month2}', [InvestigationRController::class, 'total_investigations']);
    Route::get('/investigation/total_new_customers/{year}/{month1}/{month2}', [InvestigationRController::class, 'total_new_customers']);
    Route::get('/investigation/total_investigation_sales/{year}/{month1}/{month2}', [InvestigationRController::class, 'total_investigation_sales']);
    Route::get('/investigation/total_investigation_expenses/{year}/{month1}/{month2}', [InvestigationRController::class, 'total_investigation_expenses']);

    Route::post('/investigation/total_payments_by_month', [InvestigationRController::class, 'total_payments_by_month']);
    Route::post('/investigation/total_payouts_by_month', [InvestigationRController::class, 'total_payouts_by_month']);
    Route::post('/investigation/types_payments_by_month', [InvestigationRController::class, 'types_payments_by_month']);
    Route::post('/investigation/types_payouts_by_month', [InvestigationRController::class, 'types_payouts_by_month']);
    Route::post('/investigation/careers_payments_by_month', [InvestigationRController::class, 'careers_payments_by_month']);
    Route::post('/investigation/careers_payouts_by_month', [InvestigationRController::class, 'careers_payouts_by_month']);
    Route::post('/investigation/services_number_by_month', [InvestigationRController::class, 'services_number_by_month']);
    Route::post('/investigation/customers_number_by_month', [InvestigationRController::class, 'customers_number_by_month']);
    Route::post('/investigation/payments_per_department_by_month', [InvestigationRController::class, 'payments_per_department_by_month']);

    Route::get('/investigation/report_details', [InvestigationRController::class, 'index_details'])->name('investigation.report_details.index')->middleware('sidebar.modules');
    Route::get('/investigation/report_details/list/{start_date}/{due_date}/{investigation_type_id}/{customer_id}', [InvestigationRController::class, 'list_details']);
    Route::get('/investigation/report_details/detail_total_amounts/{start_date}/{due_date}/{investigation_type_id}/{customer_id}', [InvestigationRController::class, 'detail_total_amounts']);
});
