<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AreaController;
use App\Http\Controllers\ExpenseController;

Route::group(['middleware' => ['check.session', 'user.status', 'module.permission:6']], function () {
    // CAREERS
    Route::get('/expense/areas', [AreaController::class, 'index'])->name('expense.areas.index')->middleware('sidebar.modules');
    Route::get('/expense/areas/list', [AreaController::class, 'list']);
    Route::post('/expense/areas/store', [AreaController::class, 'store']);
    Route::post('/expense/areas/update/{id}', [AreaController::class, 'update']);
    Route::delete('/expense/areas/destroy/{id}', [AreaController::class, 'destroy']);
    
    // DEGREES
    Route::get('/expense/expenses', [ExpenseController::class, 'index'])->name('expense.expenses.index')->middleware('sidebar.modules');
    Route::get('/expense/expenses/list', [ExpenseController::class, 'list']);
    Route::post('/expense/expenses/store', [ExpenseController::class, 'store']);
    Route::post('/expense/expenses/update/{id}', [ExpenseController::class, 'update']);
    Route::delete('/expense/expenses/destroy/{id}', [ExpenseController::class, 'destroy']);
    Route::get('/expense/expenses/total_expenses/{start_date}/{due_date}/{area_id}', [ExpenseController::class, 'total_expenses']);
    Route::get('/viewDocumentExpense/{idexpense}', [ExpenseController::class, 'viewFile']);
});
