<?php

use App\Http\Controllers\Admin\AcceptancesController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ClientsController;
use App\Http\Controllers\Admin\ClothesController;
use App\Http\Controllers\Admin\CompaniesController;
use App\Http\Controllers\Admin\ContractsController;
use App\Http\Controllers\Admin\EmploymentContractsController;
use App\Http\Controllers\Admin\ExpensesCategoriesController;
use App\Http\Controllers\Admin\ExpensesController;
use App\Http\Controllers\Admin\ExteraServicesController;
use App\Http\Controllers\Admin\FieldsController;
use App\Http\Controllers\Admin\InterviewManagementController;
use App\Http\Controllers\Admin\InterviewsController;
use App\Http\Controllers\Admin\InvoicesController;
use App\Http\Controllers\Admin\OrderCommentsController;
use App\Http\Controllers\Admin\OrderCompletionsController;
use App\Http\Controllers\Admin\OrderPaymentsController;
use App\Http\Controllers\Admin\OrderRejectionsController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\OrderShareController;
use App\Http\Controllers\Admin\RatingsController;
use App\Http\Controllers\Admin\RejectionsController;
use App\Http\Controllers\Admin\ServicesCategoriesController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\WorkerContractsController;
use App\Http\Controllers\Admin\WorkersController;
use App\Http\Controllers\OrderRejectionController;
use App\Http\Controllers\ProfileController;
use App\Models\Order;
use App\Models\WorkerContract;
use Illuminate\Support\Facades\Route;

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


Route::group(['prefix' => 'dashboard', 'middleware' => ['auth']],function () 
{

    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');

    // 

    Route::resource('/clients', ClientsController::class);

    Route::resource('/fields', FieldsController::class)->except(['show']);

    Route::resource('/companies', CompaniesController::class)->except(['show']);

    Route::resource('/workers', WorkersController::class);
   
    // Route::resource('/residencestatus', 'ResidenceStatusController');
   
    // Route::resource('/workerdetails', 'WorkerDetailController');
    
    // Route::resource('/genders', 'GenderController');
    
    // Route::resource('/accommodations', 'AccommodationController');
    
    // Route::resource('/adsgates', 'AdsGateController');
    
    // Route::resource('/workerpayments', 'WorkerPaymentController');



    Route::get('/contract/{order}', [OrdersController::class, 'contract'])->name('contract');
    Route::put('/contract_add/{order}', [OrdersController::class, 'contract_add'])->name('contract_add');

    Route::resource('/workercontracts', WorkerContractsController::class);
    Route::resource('/orders', OrdersController::class);


    Route::resource('/ordercomments', OrderCommentsController::class);
    Route::resource('/orderrejections', OrderRejectionsController::class);
    Route::resource('/ordercompletions', OrderCompletionsController::class);
    
    Route::post('/ordercomment/{order}', [OrdersController::class, 'ordercomment'])->name('ordercomment');
    Route::post('/ordercompletion/{order}', [OrdersController::class, 'ordercompletion'])->name('ordercompletion');
    Route::post('/orderrejection/{order}', [OrdersController::class, 'orderrejection'])->name('orderrejection');

    

    Route::get('/show_payment/{order}', [OrderPaymentsController::class, 'show_payment'])->name('show_payment');
    Route::get('/add_payment/{order}', [OrderPaymentsController::class, 'add_payment'])->name('add_payment');
    Route::put('/payment/{order}', [OrderPaymentsController::class, 'payment'])->name('payment');
    Route::put('/payment_delete/{order}', [OrderPaymentsController::class, 'payment_delete'])->name('payment_delete');


    // Route::resource('orderstatus', 'OrderStatusController');
    
    // Route::resource('orderdetail', 'OrderDetailController');
    
    // Route::resource('city', 'CityController');

    // Route::get('/show_interview/{order}', [InterviewsController::class, 'show_interview'])->name('show_interview');
    // Route::get('/add_interview/{order}', [InterviewsController::class, 'add_interview'])->name('add_interview');
    // Route::put('/interview/{order}', [InterviewsController::class, 'interview'])->name('interview');
    // Route::put('/delete_interview/{order}', [InterviewsController::class, 'delete_interview'])->name('delete_interview');

    // Route::get('/interview.index/{order}', [InterviewsController::class, 'index'])->name('interview.index');
    // Route::get('/interview.create/{order}', [InterviewsController::class, 'create'])->name('interview.create');
    // Route::put('/interview.store/{order}', [InterviewsController::class, 'store'])->name('interview.store');
    // Route::put('/interview.delete/{order}', [InterviewsController::class, 'delete_interview'])->name('interview.delete');

    
    Route::get('/worker_list/{Interview}', [InterviewsController::class, 'worker_list'])->name('worker_list');
    Route::get('/worker_evaluation_list/{Interview}', [InterviewsController::class, 'worker_evaluation_list'])->name('worker_evaluation_list');
    Route::put('/add_worker_evaluation_list/{Interview}', [InterviewsController::class, 'add_worker_evaluation_list'])->name('add_worker_evaluation_list');
    Route::put('/add_worker_list/{Interview}', [InterviewsController::class, 'add_worker_list'])->name('add_worker_list');
    Route::get('/edit_worker_list/{Interview}', [InterviewsController::class, 'edit_worker_list'])->name('edit_worker_list');
    Route::get('/interview_close/{Interview}', [InterviewsController::class, 'interview_close'])->name('interview_close');
    Route::get('/show_worker_evaluation_list/{Interview}', [InterviewsController::class, 'show_worker_evaluation_list'])->name('show_worker_evaluation_list');

    Route::get('/available_worker/{order_id}', [OrdersController::class, 'available_worker'])->name('available_worker');



    Route::resource('interviews', InterviewsController::class);

    Route::resource('interviewmanagement', InterviewManagementController::class);

    Route::resource('ratings', RatingsController::class);

    Route::resource('acceptances', AcceptancesController::class);

    Route::resource('rejections', RejectionsController::class);

    Route::resource('employmentcontracts', EmploymentContractsController::class);

    Route::resource('contracts', ContractsController::class);

    
    
    
    // Route::resource('interviewworker', 'InterviewWorkerController');
    // Route::resource('interviewaccept', 'InterviewAcceptController');
    // Route::resource('interviewreject', 'InterviewRejectController');
    // Route::resource('interviewstatus', 'InterviewStatusController');


    

})->middleware('auth');




