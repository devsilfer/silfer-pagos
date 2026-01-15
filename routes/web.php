<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\CareerController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\InstitutionTypeController;
use App\Http\Controllers\InvestigationController;
use App\Http\Controllers\InvestigationTypeController;
use App\Http\Controllers\ProjectTypeController;
use App\Http\Controllers\PaymentTagController;
use App\Http\Controllers\PaymentTypeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactMeanController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\ServiceStatusController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UbigeoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('login');
});

Route::get('/', [LoginController::class, 'index'])->name('login');


Route::post('/login/authenticate', [LoginController::class, 'authenticate']);
Route::get('/login/logout', [LoginController::class, 'logout']);
Route::get('/home', [LoginController::class, 'home'])->name('home')->middleware('sidebar.modules');
// Route::get('/home2', [LoginController::class, 'home2'])->name('home')->middleware('sidebar.modules');


include('modules/01_security.php');
include('modules/02_crm.php');
include('modules/03_investigation.php');
include('modules/04_project.php');
include('modules/05_configuration.php');
include('modules/06_expense.php');

Route::group(['middleware' => ['check.session', 'user.status']], function () {

    // GET ALL
    Route::get('/get_all/contacts', [ContactController::class, 'get_all']);
    Route::get('/get_all/contact_means', [ContactMeanController::class, 'get_all']);
    Route::get('/get_all/contacts/no_user', [ContactController::class, 'get_all_no_user']);
    Route::get('/get_all/roles', [RoleController::class, 'get_all']);
    Route::get('/get_all/institution_types', [InstitutiontypeController::class, 'get_all']);
    Route::get('/get_all/payment_tags', [PaymentTagController::class, 'get_all']);
    Route::get('/get_all/ubigeo/provincias/{departamento}', [UbigeoController::class, 'get_all_provincias']);
    Route::get('/get_all/ubigeo/distritos/{provincia}', [UbigeoController::class, 'get_all_distritos']);

    Route::get('/get_all/areas', [AreaController::class, 'get_all']);
    Route::get('/get_all/customers', [CustomerController::class, 'get_all']);
    Route::get('/get_all_comisionistas', [CustomerController::class, 'get_all_comisionistas']);
    Route::get('/get_all/expense_types', [ExpenseTypeController::class, 'get_all']);
    Route::get('/get_all/service_investigations/{customer_id}', [InvestigationController::class, 'get_all_by_customer_id']);
    Route::get('/get_all/service_projects/{customer_id}', [ProjectController::class, 'get_all_by_customer_id']);
    Route::get('/get_all/services/{customer_id}', [ServiceController::class, 'get_all_by_customer_id']);
    Route::get('/get_all/currencies', [CurrencyController::class, 'get_all']);
    Route::get('/get_all/investigation_types', [InvestigationTypeController::class, 'get_all']);
    Route::get('/get_all/project_types', [ProjectTypeController::class, 'get_all']);
    Route::get('/get_all/institutions', [InstitutionController::class, 'get_all']);
    Route::get('/get_all/careers', [CareerController::class, 'get_all']);
    Route::get('/get_all/degrees', [DegreeController::class, 'get_all']);
    Route::get('/get_all/payment_types', [PaymentTypeController::class, 'get_all']);
    Route::get('/get_all/service_statuses', [ServiceStatusController::class, 'get_all']);
});
