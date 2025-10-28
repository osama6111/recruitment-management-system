<?php

use App\Http\Controllers\Admin\AcceptancesController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdsGatesController;
use App\Http\Controllers\Admin\ClientsController;
use App\Http\Controllers\Admin\CompaniesController;
use App\Http\Controllers\Admin\ContractsController;
use App\Http\Controllers\Admin\EmploymentContractsController;
use App\Http\Controllers\Admin\FieldsController;
use App\Http\Controllers\Admin\InterviewManagementController;
use App\Http\Controllers\Admin\InterviewsController;
use App\Http\Controllers\Admin\OrderCommentsController;
use App\Http\Controllers\Admin\OrderCompletionsController;
use App\Http\Controllers\Admin\OrderPaymentsController;
use App\Http\Controllers\Admin\OrderRejectionsController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\RatingsController;
use App\Http\Controllers\Admin\RejectionsController;
use App\Http\Controllers\Admin\ResidenceStatusController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\WorkerContractsController;
use App\Http\Controllers\Admin\WorkersController;
use App\Http\Controllers\Admin\PostionsController;
use App\Models\Client;
use Illuminate\Support\Facades\Route;




    Route::get('/', function () {
        return redirect()->route('login'); // توجيه إلى صفحة تسجيل الدخول
    })->middleware('guest');
    

Route::group(['prefix' => 'dashboard', 'middleware' => ['auth']],function () 
{

    Route::resource('roles', RolesController::class);
    Route::resource('users', UsersController::class);

    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // 
    Route::resource('/adsgates', AdsGatesController::class);
    Route::resource('/postions', PostionsController::class);
    Route::resource('/residences', ResidenceStatusController::class);

    Route::resource('/clients', ClientsController::class);
    Route::get('/cr_upoad_download/{id}', [ClientsController::class, 'cr_upoad_download'])
    ->name('cr_upoad_download');

    Route::get('/cv_file_download/{id}', [WorkersController::class, 'cv_file_download'])
    ->name('cv_file_download');

    Route::get('/profile_image_download/{id}', [WorkersController::class, 'profile_image_download'])
    ->name('profile_image_download');

    
    Route::resource('/fields', FieldsController::class)->except(['show']);

    // Route::resource('/companies', CompaniesController::class)->except(['show']);

    
    Route::get('/import-workers', [WorkersController::class, 'showForm'])->name('import.form');

    Route::post('/import-workers', [WorkersController::class, 'import'])->name('import.workers');

    Route::resource('/workers', WorkersController::class);
   


    // reports 

    // Route::resource('/reports', ReportsController::class);


    Route::get('/reports/order', [ReportsController::class, 'order'])->name('reports.order');
    Route::get('/export/orders', [ReportsController::class, 'ordertoaxcel'])->name('export.orders');

    
    Route::get('/reports/orderdetails', [ReportsController::class, 'orderdetails'])->name('reports.orderdetails');
    Route::get('/export/orderdetails', [ReportsController::class, 'orderdetailstoaxcel'])->name('export.orderdetails');

    Route::get('/reports/orderpayments', [ReportsController::class, 'orderpayments'])->name('reports.orderpayments');
    Route::get('/export/orderpayments', [ReportsController::class, 'orderpaymentstoaxcel'])->name('export.orderpayments');

    Route::get('/reports/interviewreport', [ReportsController::class, 'interviewreport'])->name('reports.interviewreport');
    Route::get('/export/interviewreport', [ReportsController::class, 'interviewreporttoaxcel'])->name('export.interviewreport');

    Route::get('/reports/interviewredetailsport', [ReportsController::class, 'interviewredetailsport'])->name('reports.interviewredetailsport');
    Route::get('/export/interviewredetailsport', [ReportsController::class, 'interviewredetailsporttoaxcel'])->name('export.interviewredetailsport');

    Route::get('/reports/workerrport', [ReportsController::class, 'workerrport'])->name('reports.workerrport');
    Route::get('/export/workerrport', [ReportsController::class, 'workerrporttoaxcel'])->name('export.workerrport');

    Route::get('/reports/acceptancereport', [ReportsController::class, 'acceptancereport'])->name('reports.acceptancereport');
    Route::get('/export/acceptancereport', [ReportsController::class, 'acceptancereporttoaxcel'])->name('export.acceptancereport');

    Route::get('/reports/rejectionreport', [ReportsController::class, 'rejectionreport'])->name('reports.rejectionreport');
    Route::get('/export/rejectionreport', [ReportsController::class, 'rejectionreporttoaxcel'])->name('export.rejectionreport');

    Route::get('/reports/contractreport', [ReportsController::class, 'contractreport'])->name('reports.contractreport');
    Route::get('/export/contractreport', [ReportsController::class, 'contractreporttoaxcel'])->name('export.contractreport');


    



    Route::get('/order_transfer_file_download/{id}', [OrdersController::class, 'order_transfer_file_download'])
    ->name('order_transfer_file_download');
    Route::get('/contract/{order}', [OrdersController::class, 'contract'])->name('contract');
    Route::put('/contract_add/{order}', [OrdersController::class, 'contract_add'])->name('contract_add');

    Route::resource('/workercontracts', WorkerContractsController::class);
    Route::get('/show_order/{order}', [OrdersController::class, 'show_order'])->name('show_order');
    Route::resource('/orders', OrdersController::class);


    Route::resource('/ordercomments', OrderCommentsController::class);
    Route::get('/rejection_file_download/{id}', [OrderRejectionsController::class, 'rejection_file_download'])
    ->name('rejection_file_download');
    Route::resource('/orderrejections', OrderRejectionsController::class);
    Route::resource('/ordercompletions', OrderCompletionsController::class);
    
    Route::post('/ordercomment/{order}', [OrdersController::class, 'ordercomment'])->name('ordercomment');
    Route::post('/ordercompletion/{order}', [OrdersController::class, 'ordercompletion'])->name('ordercompletion');
    Route::post('/orderrejection/{order}', [OrdersController::class, 'orderrejection'])->name('orderrejection');

    

    Route::get('/show_payment/{order}', [OrderPaymentsController::class, 'show_payment'])->name('show_payment');
    Route::get('/add_payment/{order}', [OrderPaymentsController::class, 'add_payment'])->name('add_payment');
    Route::put('/payment/{order}', [OrderPaymentsController::class, 'payment'])->name('payment');
    Route::put('/payment_delete/{order}', [OrderPaymentsController::class, 'payment_delete'])->name('payment_delete');
    Route::get('/download-payment-receipt/{id}', [OrderPaymentsController::class, 'downloadPaymentReceipt'])
    ->name('payment.download');



    // Route::get('/worker_list/{Interview}', [InterviewsController::class, 'worker_list'])->name('worker_list');
    // Route::get('/worker_evaluation_list/{Interview}', [InterviewsController::class, 'worker_evaluation_list'])->name('worker_evaluation_list');
    // Route::put('/add_worker_evaluation_list/{Interview}', [InterviewsController::class, 'add_worker_evaluation_list'])->name('add_worker_evaluation_list');
    // Route::put('/add_worker_list/{Interview}', [InterviewsController::class, 'add_worker_list'])->name('add_worker_list');
    // Route::get('/edit_worker_list/{Interview}', [InterviewsController::class, 'edit_worker_list'])->name('edit_worker_list');
    // Route::get('/interview_close/{Interview}', [InterviewsController::class, 'interview_close'])->name('interview_close');
    // Route::get('/show_worker_evaluation_list/{Interview}', [InterviewsController::class, 'show_worker_evaluation_list'])->name('show_worker_evaluation_list');

    Route::get('/available_worker/{order_id}', [OrdersController::class, 'available_worker'])->name('available_worker');



    Route::resource('interviews', InterviewsController::class);

    Route::resource('ratings', RatingsController::class);

    Route::resource('acceptances', AcceptancesController::class);

    Route::resource('rejections', RejectionsController::class);

    Route::resource('employmentcontracts', EmploymentContractsController::class);

    Route::resource('contracts', ContractsController::class);

    
    



    

})->middleware('auth');




