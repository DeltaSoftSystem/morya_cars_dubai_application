<?php

use App\Http\Controllers\admin\AgentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\BranchController;
use App\Http\Controllers\admin\LocationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\workshopuserController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\SellerController;
use App\Http\Controllers\admin\StaffController;
use App\Http\Controllers\admin\CarController;
use App\Http\Controllers\user\UserCarController;
use App\Http\Controllers\user\UserCarImageController;
use App\Http\Controllers\user\UserCarDocumentController;
use App\Http\Controllers\user\UserPriceController;
use App\Http\Controllers\user\UserQRdetailsController;
use App\Http\Controllers\user\UserCarShiftController;
use App\Http\Controllers\user\UserDisplayController;
use App\Http\Controllers\user\UserBookingController;
use App\Http\Controllers\user\UserEnquiryController;
use App\Http\Controllers\user\InvoiceController;
use App\Http\Controllers\reports\UserRegisterController;
use App\Http\Controllers\reports\UserReportAgentController;
use App\Http\Controllers\reports\salesReportController;
use App\Http\Controllers\admin\PriceController;
use App\Http\Controllers\admin\CarImageController;
use App\Http\Controllers\admin\CarDocumentController;
use App\Http\Controllers\admin\EnquiryController;
use App\Http\Controllers\admin\DisplayController;
use App\Http\Controllers\admin\BookingController;
use App\Http\Controllers\admin\AdminInvoiceController;
use App\Http\Controllers\QRdetailsController;
use App\Http\Controllers\admin\CarShiftController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\reports\RegisterController;
use App\Http\Controllers\reports\ReportAgentController;
use Illuminate\Support\Facades\Auth;
/** Work shop controller added here */
use App\Http\Controllers\workshop\WorkshopdashboardController;
use App\Http\Controllers\workshop\JobcardController;
use App\Http\Controllers\workshop\JobController;
use App\Http\Controllers\workshop\JobInvoiceController;
use App\Http\Controllers\workshop\ReportController;
use App\Http\Controllers\ajaxController;

use App\Http\Controllers\CatalogController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    //return view('admin.login');
    return view('auth.login');
});

Auth::routes();

Route::post('/logout', [LoginController::class, 'userLogout'])->name('user.logout');

// Route::get('/home', [HomeController::class, 'index'])->name('home');
// Route::post('user/logout', [LoginController::class, 'userLogout'])->name('user.logout');

// Route::prefix('user')->name('user.')->group(function(){

// Route::middleware(['guest:web'])->group(function () {
//     Route::view('/login', [LoginController::class, 'userLogout'])->name('login');
// });

// Route::get('/inactive-car-details-cleanup', [CarController::class, 'DeleteInactiveCarDetails'])->name('inactive.car.cleanup');
Route::middleware(['auth:web'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    // Route::resource('user/uprice', UserPriceController::class);
    Route::resource('user/uenquiry', UserEnquiryController::class);
    Route::resource('user/display', UserDisplayController::class);
    // Route::resource('user/invoice', InvoiceController::class);
    Route::get('user/display', [UserDisplayController::class, 'carDisplaySearch'])->name('userSearchCarDisplay');
    Route::get('user/car/{id}/specSheet', [UserDisplayController::class, 'specSheet'])->name('userSpecSheet');
    Route::resource('user/ushift', UserCarShiftController::class);
    Route::resource('user/register', UserRegisterController::class);
    Route::get('user/registerSearch', [UserRegisterController::class, 'registerReport'])->name('registerReportSerch');
    Route::resource('user/agent-report', UserReportAgentController::class);
    Route::resource('user/booking', UserBookingController::class);
    Route::get('user/agentSearch', [UserReportAgentController::class, 'agentReport'])->name('agentReportSerch');
    Route::get('user/booking/{id}',[UserBookingController::class,'index']);
    Route::get('user/booking/booking',[UserBookingController::class,'index'])->name('user.booking');
    Route::get('user/booking/bookingInvoice/{id}',[UserBookingController::class,'bookingInvoice'])->name('user.booking.bookingInvoice');
    Route::resource('user/bookingManage', InvoiceController::class);
    Route::get('user/bookingManage/addPayment/{id}', [InvoiceController::class, 'addPayment'])->name('adminAddPayment');
    Route::post('user/bookingManage/addPayment/', [InvoiceController::class, 'addPaymentPost'])->name('adminAddPaymentPost');
    Route::get('user/bookingManage/receipt/{id}', [InvoiceController::class, 'printDueReceipt'])->name('bookingManage.receipt');
    // Route::get('user/bookingManage/receipt', [InvoiceController::class, 'printDueReceipt'])->name('user.bookingManage.receipt');
    Route::get('user/bookingManage/viewReceipt/{id}', [InvoiceController::class, 'viewReceipt'])->name('user.bookingManage.viewReceipt');

    Route::get('user/car', [UserCarController::class, 'index'])->name('car.index');
    Route::get('user/car/generate-qrcode', [UserCarController::class, 'qrCode'])->name('car.qrcode');
    Route::get('user/car/basic_details', [UserCarController::class, 'CreateStepOne'])->name('user.car.basic_details');
    Route::post('user/car/basic_details', [UserCarController::class, 'postCreateStepOne'])->name('user.car.basic_details');

    Route::get('user/car/document_details', [UserCarController::class, 'CreateStepTwo'])->name('user.car.document_details');
    Route::post('user/car/document_details', [UserCarController::class, 'postCreateStepTwo'])->name('user.car.document_details');

    Route::get('user/car/{id}/editStepOne', [UserCarController::class, 'editStepOne'])->name('user.car.editStepOne');
    Route::post('user/car/editStepOne', [UserCarController::class, 'postEditStepOne'])->name('user.car.editStepOne');
    Route::post('user/car/editStepTwo', [UserCarController::class, 'postEditStepTwo'])->name('user.car.editStepTwo');

    Route::get('user/car/{id}/show', [UserCarController::class, 'show'])->name('user.car.show');

    Route::get('user/car/{id}/vehicleDescription', [UserCarController::class, 'vehicleDescription'])->name('car.vehicleDescription');


    Route::get('user/car/{id}/image', [UserCarImageController::class, 'index'])->name('car.image.index');
    Route::post('user/image/store', [UserCarImageController::class, 'store'])->name('user.image.store');
    Route::get('user/car/{id}/destroy', [UserCarImageController::class, 'destroy'])->name('car.image.destroy');

    Route::get('user/car/{id}/document', [UserCarDocumentController::class, 'index'])->name('car.document.index');
    Route::get('user/carDocument/{id}', [UserCarDocumentController::class, 'pdfDocument'])->name('car.document.pdfDocument');
    Route::get('user/car/document/myPDF', [UserCarDocumentController::class, 'pdfDocument1'])->name('car.document.myPDF');

    Route::post('user/document/store', [UserCarDocumentController::class, 'store'])->name('user.document.store');
    Route::get('user/car/{id}/destroyDoc', [UserCarDocumentController::class, 'destroy'])->name('car.document.destroy');
    Route::get('user/qrcode', [UserQRdetailsController::class, 'index']);
    Route::post('user/qrcode', [UserQRdetailsController::class, 'store']);
    Route::post('user/logout', [LoginController::class, 'userLogout'])->name('user.logout');
    Route::get('user/getbrand',[ajaxController::class, 'getbrand']);
    Route::get('user/search_all',[HomeController::class,'search_all']);

});
Route::get('carDetails/{id}', [UserQRdetailsController::class, 'showData']);

/*admin route*/
Route::group(['prefix' => 'admin'], function () {
   /* Route::group(['middleware' => 'admin.guest'], function () {
        Route::view('/login', 'admin.login')->name('admin.login');
        Route::post('/login', [AdminController::class, 'authenticate'])->name('admin.auth');
    });*/

    Route::group(['middleware' => 'admin.auth'], function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
        Route::resource('branch', BranchController::class);
        Route::resource('location', LocationController::class);
        Route::resource('agent', AgentController::class);
        Route::resource('seller', SellerController::class);
        Route::resource('staff', StaffController::class);
        Route::resource('price', PriceController::class);
        Route::resource('enquiry', EnquiryController::class);
        //Route::resource('car/display', DisplayController::class);
        Route::resource('car/booking', BookingController::class);
        Route::resource('car/shift', CarShiftController::class);
        Route::resource('register', RegisterController::class);
        Route::resource('bookingManage', AdminInvoiceController::class);
        Route::get('bookingManage/addPayment/{id}', [AdminInvoiceController::class, 'addPayment'])->name('adminAddPayment');
        Route::post('bookingManage/addPayment/', [AdminInvoiceController::class, 'addPaymentPost'])->name('adminAddPaymentPost');
        Route::get('bookingManage/receipt/{id}', [AdminInvoiceController::class, 'printDueReceipt'])->name('bookingManage.receipt');
        // Route::get('bookingManage/receipt', [AdminInvoiceController::class, 'printDueReceipt'])->name('admin.bookingManage.receipt');
        Route::get('bookingManage/viewReceipt/{id}', [AdminInvoiceController::class, 'viewReceipt'])->name('admin.bookingManage.viewReceipt');
        Route::get('registerSearch', [RegisterController::class, 'registerReport'])->name('registerReportSerch');
        Route::resource('agent-report', ReportAgentController::class);
        Route::get('agentSearch', [ReportAgentController::class, 'agentReport'])->name('agentReportSerch');
        Route::get('sales-report',[salesReportController::class,'index'])->name('salesreport');
        Route::get('sales-report/search',[salesReportController::class,'search'])->name('salesreport');

        Route::get('car/booking/{id}',[BookingController::class,'index']);
        Route::get('car/booking/booking',[BookingController::class,'index'])->name('car.booking');
        Route::get('car/booking/bookingInvoice/{id}',[BookingController::class,'bookingInvoice'])->name('admin.booking.bookingInvoice');
        Route::get('sold-car', [CarController::class, 'soldCars'])->name('adminsoldCars');


        Route::get('car/display', [DisplayController::class, 'carDisplaySearch'])->name('searchCarDisplay');
        Route::get('car/{id}/specSheet', [DisplayController::class, 'specSheet'])->name('adminSpecSheet');
        Route::get('car', [CarController::class, 'index'])->name('car.index');
        Route::get('car/generate-qrcode', [CarController::class, 'qrCode'])->name('car.qrcode');
        Route::get('car/basic_details', [CarController::class, 'CreateStepOne'])->name('car.basic_details');
        Route::post('car/basic_details', [CarController::class, 'postCreateStepOne'])->name('car.basic_details');

        Route::get('car/document_details', [CarController::class, 'CreateStepTwo'])->name('car.document_details');
        Route::post('car/document_details', [CarController::class, 'postCreateStepTwo'])->name('car.document_details');

        Route::get('car/{id}/editStepOne', [CarController::class, 'editStepOne'])->name('car.editStepOne');
        Route::post('car/editStepOne', [CarController::class, 'postEditStepOne'])->name('car.editStepOne');
        Route::post('car/editStepTwo', [CarController::class, 'postEditStepTwo'])->name('car.editStepTwo');

        Route::get('car/{id}/show', [CarController::class, 'show'])->name('car.show');
        Route::get('car/{id}/vehicleDescription', [CarController::class, 'vehicleDescription'])->name('car.vehicleDescription');
         Route::get('car/{id}/booking_cancel', [CarController::class, 'booking_cancel'])->name('car.booking_cancel');
        Route::post('car/booking_cancel_confirm', [CarController::class, 'booking_cancel_confirm'])->name('car.booking_cancel_confirm');

        Route::get('car/{id}/image', [CarImageController::class, 'index'])->name('car.image.index');
        Route::post('image/store', [CarImageController::class, 'store'])->name('car.image.store');
        Route::get('car/{id}/destroy', [CarImageController::class, 'destroy'])->name('car.image.destroy');
        Route::post('car/mainImage', [CarImageController::class, 'mainImage'])->name('car.image.mainImage');

        Route::get('car/{id}/document', [CarDocumentController::class, 'index'])->name('car.document.index');
        Route::get('car/document/myPDF', [CarDocumentController::class, 'pdfDocument1'])->name('car.document.myPDF');

        Route::post('document/store', [CarDocumentController::class, 'store'])->name('car.document.store');
        Route::get('car/{id}/destroyDoc', [CarDocumentController::class, 'destroy'])->name('car.document.destroy');
        Route::get('qrcode', [QRdetailsController::class, 'index']);
        Route::post('qrcode', [QRdetailsController::class, 'store']);

        Route::get('getbrand',[ajaxController::class, 'getbrand']);
        Route::get('search_all',[HomeController::class,'search_all']);



        Route::get('cars/brands', [CarController::class, 'getBrands'])->name('cars.brands');
        Route::get('cars/brands/create', [CarController::class, 'createBrands'])->name('cars.create.brands');
        Route::post('cars/brands/store', [CarController::class, 'storeBrands'])->name('cars.store.brands');

        Route::get('cars/brand/{id}/edit', [CarController::class, 'editBrands'])->name('cars.edit.brands');
        Route::post('cars/brand/update', [CarController::class, 'updateBrands'])->name('cars.update.brands');
        Route::get('cars/brand/{id}/show', [CarController::class, 'showBrands'])->name('cars.show.brands');




        Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });

});



/** Customer Car Show */
Route::get('carDetails/{id}', [QRdetailsController::class, 'showData']);
Route::get('customer/brand', [customerController::class, 'brand'])->name('customer.brand');
Route::get('customer', [customerController::class, 'index'])->name('customer.index');
Route::get('customer/display/{id}', [customerController::class, 'display'])->name('customer.display');
Route::get('customer/display/', [customerController::class, 'displaySearch'])->name('customer.displaySearch');
Route::get('customer/{id}/show', [customerController::class, 'show'])->name('customer.show');
Route::get('admin/carDocument/{id}', [CarDocumentController::class, 'pdfDocument'])->name('car.document.pdfDocument');
route::get('customer/display/{id}/getmultimg', [customerController::class, 'getmultimg']);
Route::get('admin/getbrand',[ajaxController::class, 'getbrand']);
/** Customer Car Show End*/










/*Workshop route*/
Route::group(['prefix' => 'workshop'], function() {
    Route::group(['middleware' => 'workshop.guest'], function(){
        Route::view('/','workshop.login')->name('workshop.login');
        Route::view('/login','workshop.login')->name('workshop.login');
        Route::post('/login',[workshopuserController::class, 'authenticate'])->name('workshop.auth');
    });



    Route::group(['middleware' => 'workshop.auth'], function(){
        Route::get('/dashboard',[WorkshopdashboardController::class, 'dashboard'])->name('workshop.dashboard');
        Route::get('/logout', [workshopuserController::class, 'logout'])->name('workshop.logout');
        Route::resource('jobcard', JobcardController::class);
        Route::get('manage-job-card', [JobcardController::class, 'ManageJobCardView'])->name('manage-job-card');
        Route::get('create/{id}', [JobcardController::class, 'CreateJobCardView']);
        Route::get('jobcard/print/{id}', [JobcardController::class,'print']);
        Route::get('jobs/{id}', [JobController::class,'create'])->name('workshop.jobs');
        Route::post('jobs/store',[JobController::class,'store'])->name('workshop.jobs.store');
        Route::get('jobs/show/{id}', [JobController::class,'show'])->name('workshop.jobs.show');
        Route::get('jobs/{id}/edit', [JobController::class,'edit'])->name('workshop.jobs.edit');
        Route::get('jobs/{id}/edit', [JobController::class,'edit'])->name('workshop.jobs.edit');
        Route::post('jobs/update/', [JobController::class,'update'])->name('workshop.jobs.update');
        Route::resource('invoice', JobInvoiceController::class);
        Route::get('invoice/print/{id}', [JobInvoiceController::class,'invoice_print'])->name('workshop.invoice.print');
        Route::get('getjobcard',[JobInvoiceController::class,'getjobcard']);
         Route::get('jobcard_report',[ReportController::class,'jobcard_report']);

        Route::get('jobcard-report/search',[ReportController::class,'jobcard_search'])->name('jobcardreport');
        Route::get('invoice_report',[ReportController::class,'invoice_report']);

        Route::get('invoice-report/search',[ReportController::class,'invoice_search'])->name('invoicereport');
    });
});



/*catalog design*/
Route::get('catalog',[CatalogController::class, 'index']);
Route::get('catalog/cars/{id}/showcase-images', [CatalogController::class, 'getShowcaseImages']);
Route::post('catalog/generatepdf/', [CatalogController::class, 'generateCatelogPDF'])->name('catalog.generatepdf');
/*catalog design end*/

$staticPdfPath = public_path('pdf/moryacar_static_catalog.pdf');

Route::get('/test-pdf', function () use ($staticPdfPath) {
    return response()->file($staticPdfPath);
});
