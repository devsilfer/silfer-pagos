<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\DeliverableController;
use App\Http\Controllers\reportes\ProjectRController;

Route::group(['middleware' => ['check.session', 'user.status', 'module.permission:4']], function () {

    // SERVICES
    Route::get('/project/services', [ProjectController::class, 'index'])->name('project.services.index')->middleware('sidebar.modules');
    Route::get('/project/services/list', [ProjectController::class, 'list']);
    Route::post('/project/services/store', [ProjectController::class, 'store']);
    Route::post('/project/services/update/{id}', [ProjectController::class, 'update']);
    Route::get('/projectContract/{id}', [ProjectController::class, 'viewFile']);
    Route::get('/projectOrder/{id}', [ProjectController::class, 'viewFileOrder']);
    Route::delete('/project/services/destroy/{id}', [ProjectController::class, 'destroy']);


    // PAYMENTS
    Route::get('/project/payments', [PaymentController::class, 'project_index'])->name('project.payments.index')->middleware('sidebar.modules');
    Route::post('/project/payments/list', [PaymentController::class, 'project_list']);
    Route::post('/project/payments/store', [PaymentController::class, 'project_store']);
    Route::post('/project/payments/update/{id}', [PaymentController::class, 'project_update']);
    Route::delete('/project/payments/destroy/{id}', [PaymentController::class, 'project_destroy']);
    Route::get('/project/payments/get_info/{id}', [PaymentController::class, 'project_get_info']);


    // PAYOUTS
    Route::get('/project/payouts', [PayoutController::class, 'project_index'])->name('project.payouts.index')->middleware('sidebar.modules');
    Route::post('/project/payouts/list', [PayoutController::class, 'project_list']);
    Route::post('/project/payouts/store', [PayoutController::class, 'project_store']);
    Route::post('/project/payouts/update/{id}', [PayoutController::class, 'project_update']);
    Route::delete('/project/payouts/destroy/{id}', [PayoutController::class, 'project_destroy']);

    // INVOICES
    Route::post('/project/invoices/list', [InvoiceController::class, 'list']);
    Route::post('/project/invoices/store', [InvoiceController::class, 'store']);
    Route::post('/project/invoices/update/{id}', [InvoiceController::class, 'update']);
    Route::delete('/project/invoices/destroy/{id}', [InvoiceController::class, 'destroy']);
    Route::get('/proyectos/factura/{id}', [InvoiceController::class, 'viewFileInvoice']);
    Route::get('/proyectos/detraccion/{id}', [InvoiceController::class, 'viewFileDetraction']);

    // INVOICES
    Route::post('/project/deliverables/list', [DeliverableController::class, 'list']);
    Route::post('/project/deliverables/store', [DeliverableController::class, 'store']);
    Route::post('/project/deliverables/update/{id}', [DeliverableController::class, 'update']);
    Route::delete('/project/deliverables/destroy/{id}', [DeliverableController::class, 'destroy']);
    Route::get('/proyectos/entregable/{id}', [DeliverableController::class, 'viewFileDeliverable']);

    // REPORTS
    Route::get('/project/reports', [ProjectRController::class, 'index'])->name('project.reports.index')->middleware('sidebar.modules');
    // REPORT - STATISTICS
    Route::get('/project/total_projects/{year}/{month1}/{month2}', [ProjectRController::class, 'total_projects']);
    Route::get('/project/total_new_customers/{year}/{month1}/{month2}', [ProjectRController::class, 'total_new_customers']);
    Route::get('/project/total_project_sales/{year}/{month1}/{month2}', [ProjectRController::class, 'total_project_sales']);
    Route::get('/project/total_project_expenses/{year}/{month1}/{month2}', [ProjectRController::class, 'total_project_expenses']);
    // REPORT - GRAPHICS
    Route::post('/project/total_payments_by_month', [ProjectRController::class, 'total_payments_by_month']);
    Route::post('/project/total_payouts_by_month', [ProjectRController::class, 'total_payouts_by_month']);
    Route::post('/project/types_payments_by_month', [ProjectRController::class, 'types_payments_by_month']);
    Route::post('/project/types_payouts_by_month', [ProjectRController::class, 'types_payouts_by_month']);
    Route::post('/project/services_number_by_month', [ProjectRController::class, 'services_number_by_month']);
    Route::post('/project/customers_number_by_month', [ProjectRController::class, 'customers_number_by_month']);
    Route::post('/project/payments_per_department_by_month', [ProjectRController::class, 'payments_per_department_by_month']);


    Route::get('/project/report_details', [ProjectRController::class, 'index_details'])->name('project.report_details.index')->middleware('sidebar.modules');
    Route::post('/project/report_details/list', [ProjectRController::class, 'list_details']);
    Route::get('/project/report_details/detail_total_amounts/{start_date}/{due_date}/{project_type_id}/{customer_id}', [ProjectRController::class, 'detail_total_amounts']);
});
