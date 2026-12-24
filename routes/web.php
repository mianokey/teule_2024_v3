<?php

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnimationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\PettycashController;
use App\Http\Controllers\SustainabilityController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\DonationCommunicationController;
use App\Http\Controllers\Admin\Finance\CostCentreBudgetController;
use App\Http\Controllers\Admin\Finance\CostCentreController;
use App\Http\Controllers\Admin\Finance\FinancePeriodController;
use App\Http\Controllers\Admin\MpesaTransactionController;
use App\Http\Controllers\Admin\StoreItemCategoryController;
use App\Http\Controllers\Admin\StoreUnitController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\StoreItemController;
use App\Http\Controllers\Admin\StoreItemVariantController;
use App\Http\Controllers\Admin\StoreReceiptController;
use App\Http\Controllers\Admin\StoreReceiptItemController;
use App\Http\Controllers\Admin\StoreStockController;
use App\Http\Controllers\Admin\StoreRequisitionController;
use App\Http\Controllers\Admin\StoreFulfillmentController;
use App\Http\Controllers\Admin\StoreLpoController;
use App\Http\Controllers\Admin\StoreReportController;
use App\Http\Controllers\Admin\StoreStockAdjustmentController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\WorkflowNotificationController;
use App\Models\Donation;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\Admin\DonorIntelligenceController;
use App\Http\Controllers\Admin\DonorRelationshipCommunicationController;
use App\Http\Controllers\Admin\DonorTaskController;
use App\Http\Controllers\Admin\Finance\FundReceiptController;
use App\Http\Controllers\Admin\MpesaCollector\MpesaCollectorDeviceManagementController;
use App\Http\Controllers\Admin\MpesaCollector\MpesaCollectorMessageManagementController;
use App\Http\Controllers\Admin\MpesaCollector\MpesaCollectorTransactionManagementController;
use App\Http\Controllers\Admin\MpesaCollector\MpesaCollectorSyncLogManagementController;
use App\Http\Controllers\Api\MpesaCollectorDeviceController;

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

// Public routes without authentication
Route::middleware(['web'])->group(function () {
    Route::view('/giving-tuesday', 'giving-tuesday.index')->name('giving-tuesday');
    Route::view('/', 'giving-tuesday.index')->name('giving-tuesday');
    // Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/donate', [HomeController::class, 'donate'])->name('donate');
    Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
    Route::get('/blog/show', [HomeController::class, 'blogshow'])->name('blogshow');
    Route::get('/history', [HomeController::class, 'history'])->name('history');
    Route::get('/founders', [HomeController::class, 'founders'])->name('founders');
    Route::get('/team', [HomeController::class, 'team'])->name('team');
    Route::get('/board', [HomeController::class, 'board'])->name('board');
    Route::get('/children-profiles', [HomeController::class, 'children-profiles'])->name('children-profiles');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::post('/contact', [HomeController::class, 'contact_message'])->name('contact_message');
    Route::get('/sponsor', [HomeController::class, 'sponsorship'])->name('sponsorship');
    Route::get('/sponsorship', [HomeController::class, 'sponsorship'])->name('sponsorship_old');
    Route::get('/child/profile/{id}', [HomeController::class, 'sponsorship_card'])->name('sponsorship_card');
    Route::get('/apply_internship', [HomeController::class, 'apply_intern'])->name('apply_intern');
    Route::post('/apply_internship', [HomeController::class, 'apply_intern_post'])->name('apply_intern_post');
    Route::get('/sustainability/{id}/{title}', [SustainabilityController::class, 'index'])->name('sustainability');
    Route::get('/volunteer', [HomeController::class, 'volunteer'])->name('volunteer');
    Route::get('/tla', [HomeController::class, 'tla'])->name('tla');
    Route::get('/whatsnew', [HomeController::class, 'latest'])->name('latest');
    Route::get('/program', [HomeController::class, 'program'])->name('program');
    Route::get('/gallery/{selectedYear?}', [HomeController::class, 'gallery'])->name('gallery');
    Route::get('/educationfund', [HomeController::class, 'edu_fund'])->name('edu_fund');
    Route::get('/readmore/{documentName}', [HomeController::class, 'readmore'])->name('readmore');
    Route::get('/aboutus_more', [HomeController::class, 'aboutus_home'])->name('aboutus_home');
    Route::get('/scholarship', [HomeController::class, 'scholarship'])->name('scholarship');
    Route::get('/error', [HomeController::class, 'showErrorPage'])->name('error');
    Route::post('/mark-animation-shown', [AnimationController::class, 'markAnimationShown'])->name('mark-animation-shown');
    Route::get('/careers', [HomeController::class, 'careers'])->name('careers');
    Route::get('/needboard', [HomeController::class, 'history'])->name('history');


    // Merchandise routes
     Route::get('/merch', [MerchandiseController::class,'index'])->name('merch.index');
    Route::get('/merch/{product}', [MerchandiseController::class,'show'])->name('merch.show');
    Route::post('/merch/checkout', [MerchandiseController::class,'checkout'])->name('merch.checkout');
    Route::post('/merch/place-order', [MerchandiseController::class,'placeOrder'])->name('merch.placeOrder');
    Route::get('/merch/thankyou/{order}', [MerchandiseController::class,'thankYou'])->name('merch.thankyou');

    // M-PESA routes
    Route::post('/merch/mpesa/pay/{order}', [MerchandiseController::class,'mpesaPay'])->name('merch.mpesaPay');
    Route::post('/merch/mpesa/callback', [MerchandiseController::class,'mpesaCallback'])->name('merch.mpesaCallback');


// Keep your existing GET route if it is already defined.
Route::get('/donations/verify/{encodedDonationNumber}', [DonationController::class, 'verifyReceipt'])->name('donations.verify');
Route::post('/donations/verify/{encodedDonationNumber}/confirm',[DonationController::class, 'confirmReceipt'])->middleware('throttle:5,1')->name('donations.verify.confirm');


Route::get('/careers/{slug}', function ($slug) {
    $jobs = include resource_path('data/jobs.php');

    if (!isset($jobs[$slug])) {
        abort(404);
    }

    $job = $jobs[$slug];
    return view('careers.job-detail', compact('job', 'slug'));
})->name('careers.show');

});


// Auth routes
Auth::routes([
    'register' => false,
]);


// Authenticated routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/newchild', [AdminController::class, 'newchild_index'])->name('newchild.index');
    Route::post('/newchild', [AdminController::class, 'newchild_store'])->name('newchild.store');
    Route::get('/children', [AdminController::class, 'children_list'])->name('children.index');
    Route::get('/children/sponscard', [AdminController::class, 'spons_card'])->name('children.sponscard');
    Route::get('/children/{id}/edit', [AdminController::class, 'child_edit'])->name('child.edit.index');
    Route::put('children/{id}/update',[AdminController::class, 'child_update'])->name('child_update');
    Route::delete('/children/{id}', [AdminController::class, 'child_delete'])->name('child_delete');
    Route::post('/children/card/bio', [AdminController::class, 'saveBio']);
    Route::get('/children/cards/select', [AdminController::class, 'child_card_select']);


    

    //system user routes
    Route::get('/users', [AdminController::class, 'user_index'])->name('admin.user.index');
    Route::get('/user/create', [AdminController::class, 'user_create'])->name('admin.user.create');
    Route::post('/user/store', [AdminController::class, 'user_store'])->name('admin.user.store');
    Route::get('/user/{id}/edit', [AdminController::class, 'user_edit'])->name('admin.user.edit');
    Route::patch('/user/update/{id}', [AdminController::class, 'user_update'])->name('admin.user.update');
    Route::delete('/user/{id}/delete', [AdminController::class, 'user_delete'])->name('admin.user.delete');
    Route::put('user/{userId}/assign-role', [AdminController::class, 'updateRoles'])->name('admin.user.updateRoles');


   
// Donation routes
Route::get('donors/{donor}/statement', [DonorController::class, 'statement'])->name('admin.donors.statement');
Route::get('donors/{donor}/statement/preview', [DonorController::class, 'statementPreview'])->name('admin.donors.statement.preview');
Route::get('donors/{donor}/statement', [DonorController::class, 'statement'])->name('admin.donors.statement');
Route::post('donors/{donor}/relationship-communications',[DonorRelationshipCommunicationController::class, 'store'])->name('admin.donors.relationship-communications.store');
Route::get('donors/{donor}/relationship-communications',[DonorRelationshipCommunicationController::class, 'index'])->name('admin.donors.relationship-communications.index');
Route::get('donors/{donor}/tasks', [DonorTaskController::class, 'index'])->name('admin.donors.tasks.index');
Route::post('donors/{donor}/tasks', [DonorTaskController::class, 'store'])->name('admin.donors.tasks.store');
Route::patch('donors/{donor}/tasks/{task}/status', [DonorTaskController::class, 'updateStatus'])->name('admin.donors.tasks.status');

Route::resource('donors', DonorController::class)->names('admin.donors');

 //donation routes
Route::get('donation-communications', [DonationCommunicationController::class, 'index'])->name('admin.donation-communications.index');
Route::get('donation-communications/{communication}', [DonationCommunicationController::class, 'show'])->name('admin.donation-communications.show');
Route::patch('donation-communications/{communication}/cancel', [DonationCommunicationController::class, 'cancel'])->name('admin.donation-communications.cancel');
Route::post('donations/{donation}/resend-thank-you', [DonationController::class, 'resendThankYou'])->name('admin.donations.resend-thank-you');
Route::get('donations/{donation}/receipt', [DonationController::class, 'receipt'])->name('admin.donations.receipt');
Route::get('donations/export/{format}', [DonationController::class, 'export'])->where('format', 'pdf|xlsx|csv')->name('admin.donations.export');
Route::resource('donations', DonationController::class)->names('admin.donations');


    // Donor Intelligence Dashboard
Route::get('donor-intelligence', [DonorIntelligenceController::class, 'index'])->name('admin.donor-intelligence.index');
Route::get('donor-intelligence/export/{format}',[DonorIntelligenceController::class, 'export'])->where('format', 'pdf|csv')->name('admin.donor-intelligence.export');


    // Stores - Item Categories

Route::resource('store-categories', StoreItemCategoryController::class)->parameters(['store-categories' => 'storeCategory'])->names('admin.store-categories');

Route::patch('store-categories/{storeCategory}/toggle-status', [StoreItemCategoryController::class, 'toggleStatus'])->name('admin.store-categories.toggle-status');


// Stores - Units

Route::resource('store-units', StoreUnitController::class)->parameters(['store-units' => 'storeUnit'])->names('admin.store-units');

Route::patch('store-units/{storeUnit}/toggle-status', [StoreUnitController::class, 'toggleStatus'])->name('admin.store-units.toggle-status');


// Stores - Physical/Logical Stores

Route::get('stores/store-requisitions', [StoreRequisitionController::class, 'index'])->name('admin.stores.store-requisitions.index');
Route::get('stores/store-requisitions/create', [StoreRequisitionController::class, 'create'])->name('admin.stores.store-requisitions.create');
Route::post('stores/store-requisitions', [StoreRequisitionController::class, 'store'])->name('admin.stores.store-requisitions.store');
Route::get('stores/store-requisitions/{storeRequisition}/edit', [StoreRequisitionController::class, 'edit'])->name('admin.stores.store-requisitions.edit');
Route::put('stores/store-requisitions/{storeRequisition}', [StoreRequisitionController::class, 'update'])->name('admin.stores.store-requisitions.update');
Route::post('stores/store-requisitions/{storeRequisition}/submit', [StoreRequisitionController::class, 'submit'])->name('admin.stores.store-requisitions.submit');
Route::post('stores/store-requisitions/{storeRequisition}/approve', [StoreRequisitionController::class, 'approve'])->name('admin.stores.store-requisitions.approve');
Route::post('stores/store-requisitions/{storeRequisition}/reject', [StoreRequisitionController::class, 'reject'])->name('admin.stores.store-requisitions.reject');
Route::post('stores/store-requisitions/{storeRequisition}/send-back', [StoreRequisitionController::class, 'sendBack'])->name('admin.stores.store-requisitions.send-back');
Route::get('stores/store-requisitions/{storeRequisition}', [StoreRequisitionController::class, 'show'])->name('admin.stores.store-requisitions.show');
Route::delete( '/stores/store-requisitions/{storeRequisition}',[StoreRequisitionController::class, 'destroy'])->name('admin.stores.store-requisitions.destroy');
// Stores - Fulfillments
Route::post('/stores/store-requisitions/{storeRequisition}/fulfill', [StoreFulfillmentController::class, 'store'])->name('admin.stores.store-requisitions.fulfill');
Route::get( '/stores/store-requisitions/fulfillments/{fulfillment}/receipt',[StoreFulfillmentController::class, 'receipt'])->name('admin.stores.store-requisitions.fulfillments.receipt');
Route::post('/stores/store-requisitions/{storeRequisition}/cancel',[StoreRequisitionController::class, 'cancel'])->name('admin.stores.store-requisitions.cancel');



Route::resource('stores', StoreController::class)->parameters(['stores' => 'store'])->names('admin.stores');

Route::patch('stores/{store}/toggle-status', [StoreController::class, 'toggleStatus'])->name('admin.stores.toggle-status');


// Stores - Items

Route::resource('store-items', StoreItemController::class)->parameters(['store-items' => 'storeItem'])->names('admin.store-items');

Route::patch('store-items/{storeItem}/toggle-status', [StoreItemController::class, 'toggleStatus'])->name('admin.store-items.toggle-status');


// Stores - Reports
Route::get('store-reports', [StoreReportController::class, 'index'])->name('admin.store-reports.index');
Route::get('store-reports/export/{format}', [StoreReportController::class, 'export'])->where('format', 'pdf|xlsx|csv')->name('admin.store-reports.export');




//finance routes
   // Finance routes
    Route::resource('finance/cost-centres', CostCentreController::class)->except(['show', 'destroy'])
        ->names([
            'index' => 'admin.finance.cost-centres.index',
            'create' => 'admin.finance.cost-centres.create',
            'store' => 'admin.finance.cost-centres.store',
            'edit' => 'admin.finance.cost-centres.edit',
            'update' => 'admin.finance.cost-centres.update',
        ]);

    Route::patch( 'finance/cost-centres/{costCentre}/toggle-status',[CostCentreController::class, 'toggleStatus'])->name('admin.finance.cost-centres.toggle-status');

    // Finance Periods
Route::get('finance/periods', [FinancePeriodController::class, 'index'])->name('admin.finance.periods.index');
Route::get('finance/periods/create', [FinancePeriodController::class, 'create']) ->name('admin.finance.periods.create');
Route::post('finance/periods', [FinancePeriodController::class, 'store'])->name('admin.finance.periods.store');
Route::patch('finance/periods/{financePeriod}/close', [FinancePeriodController::class, 'close'])->name('admin.finance.periods.close');
Route::patch('finance/periods/{financePeriod}/reopen', [FinancePeriodController::class, 'reopen'])->name('admin.finance.periods.reopen');


// Finance Monthly Budgets
Route::get('finance/budgets', [CostCentreBudgetController::class, 'index'])->name('admin.finance.budgets.index');
Route::get('finance/budgets/create', [CostCentreBudgetController::class, 'create'])->name('admin.finance.budgets.create');
Route::get('finance/budgets/{budget}', [CostCentreBudgetController::class, 'show'])->name('admin.finance.budgets.show');
Route::post('finance/budgets', [CostCentreBudgetController::class, 'store'])->name('admin.finance.budgets.store');
Route::get('finance/budgets/{budget}/edit', [CostCentreBudgetController::class, 'edit'])->name('admin.finance.budgets.edit');
Route::put('finance/budgets/{budget}', [CostCentreBudgetController::class, 'update'])->name('admin.finance.budgets.update');

// Monthly Budget Approval Workflow
Route::post( 'finance/budgets/{budget}/submit',[CostCentreBudgetController::class, 'submit'])->name('admin.finance.budgets.submit');
Route::post('finance/budgets/{budget}/approve', [CostCentreBudgetController::class, 'approve'])->name('admin.finance.budgets.approve');
Route::post('finance/budgets/{budget}/send-back',[CostCentreBudgetController::class, 'sendBack'])->name('admin.finance.budgets.send-back');
Route::post('finance/budgets/{budget}/reject',[CostCentreBudgetController::class, 'reject'])->name('admin.finance.budgets.reject');

// Finance Fund Receipts
Route::get('finance/fund-receipts', [FundReceiptController::class, 'index'])->name('admin.finance.fund-receipts.index');
Route::get('finance/fund-receipts/create', [FundReceiptController::class, 'create'])->name('admin.finance.fund-receipts.create');
Route::post('finance/fund-receipts', [FundReceiptController::class, 'store'])->name('admin.finance.fund-receipts.store');
Route::get('finance/fund-receipts/{fundReceipt}', [FundReceiptController::class, 'show'])->name('admin.finance.fund-receipts.show');
Route::get('finance/fund-receipts/{fundReceipt}/edit', [FundReceiptController::class, 'edit'])->name('admin.finance.fund-receipts.edit');
Route::put('finance/fund-receipts/{fundReceipt}', [FundReceiptController::class, 'update'])->name('admin.finance.fund-receipts.update');

// New Petty Cash - Funding Releases
Route::prefix('finance/petty-cash/funding')
    ->name('admin.finance.petty-cash.funding.')
    ->controller(\App\Http\Controllers\Admin\Finance\PettyCashFundingController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{release}', 'show')->name('show');
        Route::post('/{release}/post', 'post')->name('post');
    });
    

// Workflow Notifications
Route::get('/workflow-notifications', [WorkflowNotificationController::class, 'index'])->name('workflow-notifications.index');
Route::get('/workflow-notifications/feed', [WorkflowNotificationController::class, 'feed'])->name('workflow-notifications.feed');
Route::post('/workflow-notifications/{id}/read', [WorkflowNotificationController::class, 'markAsRead'])->name('workflow-notifications.read');
Route::post('/workflow-notifications/read-all', [WorkflowNotificationController::class, 'markAllAsRead'])->name('workflow-notifications.read-all');

//push subscription routes
Route::post('/push-subscriptions', [\App\Http\Controllers\PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
Route::delete('/push-subscriptions', [\App\Http\Controllers\PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');



// Stores - Item Variants

Route::resource('store-items.variants', StoreItemVariantController::class)->parameters(['store-items' => 'storeItem', 'variants' => 'variant'])->names('admin.store-item-variants');
Route::patch('store-items/{storeItem}/variants/{variant}/toggle-status', [StoreItemVariantController::class, 'toggleStatus'])->name('admin.store-item-variants.toggle-status');


Route::get( 'store-stock-adjustments/create',  [StoreStockAdjustmentController::class, 'create'])->middleware('permission:ADJUST STORE STOCK')->name('admin.store-stock-adjustments.create');
Route::post('store-stock-adjustments',[StoreStockAdjustmentController::class, 'store'])->middleware('permission:ADJUST STORE STOCK')->name('admin.store-stock-adjustments.store');


// Stores - Receipts

Route::resource('store-receipts', StoreReceiptController::class)->parameters(['store-receipts' => 'storeReceipt'])->names('admin.store-receipts');

Route::post('store-receipts/{storeReceipt}/items', [StoreReceiptItemController::class, 'store'])->name('admin.store-receipt-items.store');

Route::put('store-receipts/{storeReceipt}/items/{storeReceiptItem}', [StoreReceiptItemController::class, 'update'])->name('admin.store-receipt-items.update');

Route::delete('store-receipts/{storeReceipt}/items/{storeReceiptItem}', [StoreReceiptItemController::class, 'destroy'])->name('admin.store-receipt-items.destroy');

Route::post('store-receipts/{storeReceipt}/post', [StoreReceiptController::class, 'post'])->name('admin.store-receipts.post');


// Stores - Stock

Route::get('store-stock', [StoreStockController::class, 'index'])->name('admin.store-stock.index');

Route::get('store-stock/{storeStock}/ledger', [StoreStockController::class, 'ledger'])->name('admin.store-stock.ledger');


//supplier routes

Route::resource('suppliers', SupplierController::class) ->names('admin.suppliers');

Route::patch( 'suppliers/{supplier}/activate', [SupplierController::class, 'activate'])->name('admin.suppliers.activate');

Route::patch('suppliers/{supplier}/deactivate',[SupplierController::class, 'deactivate'])->name('admin.suppliers.deactivate');


Route::resource('store-lpos', StoreLpoController::class)->names('admin.store-lpos');
Route::resource('store-lpos/{storeLpo}/edit', StoreLpoController::class)->names('admin.store-lpos.edit');
Route::post('store-lpos/{storeLpo}/submit',[StoreLpoController::class, 'submit'])->name('admin.store-lpos.submit');
Route::post('store-lpos/{storeLpo}/approval',[StoreLpoController::class, 'approval'])->name('admin.store-lpos.approval');
Route::get('store-lpos/{storeLpo}/pdf',[StoreLpoController::class, 'pdf'])->name('admin.store-lpos.pdf');


/*
| M-Pesa transaction review routes
|--------------------------------------------------------------------------
*/
Route::get( 'mpesa-transactions',  [MpesaTransactionController::class, 'index'] )->name('admin.mpesa-transactions.index');
Route::get('mpesa-transactions/{mpesaTransaction}', [MpesaTransactionController::class, 'show'])->name('admin.mpesa-transactions.show');
Route::post('mpesa-transactions/{mpesaTransaction}/confirm',[MpesaTransactionController::class, 'confirm'])->name('admin.mpesa-transactions.confirm');
Route::post( 'mpesa-transactions/{mpesaTransaction}/reject', [MpesaTransactionController::class, 'reject'])->name('admin.mpesa-transactions.reject');


/*
|--------------------------------------------------------------------------
| M-Pesa Collector Device Management
|--------------------------------------------------------------------------
*/


// =========================================================
// M-PESA COLLECTOR
// =========================================================

Route::prefix('mpesa-collector')->name('admin.mpesa-collector.')->group(function () {

    // DEVICES
    Route::get('/devices', [MpesaCollectorDeviceManagementController::class, 'index'])->middleware('permission:VIEW MPESA COLLECTOR DEVICES')->name('devices.index');
    Route::patch('/devices/{id}/approve', [MpesaCollectorDeviceManagementController::class, 'approve'])->middleware('permission:APPROVE MPESA COLLECTOR DEVICES')->name('devices.approve');
    Route::patch('/devices/{id}/reject', [MpesaCollectorDeviceManagementController::class, 'reject'])->middleware('permission:APPROVE MPESA COLLECTOR DEVICES')->name('devices.reject');
    Route::patch('/devices/{id}/suspend', [MpesaCollectorDeviceManagementController::class, 'suspend'])->middleware('permission:MANAGE MPESA COLLECTOR DEVICES')->name('devices.suspend');
    Route::patch('/devices/{id}/revoke', [MpesaCollectorDeviceManagementController::class, 'revoke'])->middleware('permission:MANAGE MPESA COLLECTOR DEVICES')->name('devices.revoke');

    // MESSAGES
    Route::get('/messages', [MpesaCollectorMessageManagementController::class, 'index'])->middleware('permission:VIEW MPESA COLLECTOR MESSAGES')->name('messages.index');
    Route::patch('/messages/{id}/retry', [MpesaCollectorMessageManagementController::class, 'retry'])->middleware('permission:RETRY MPESA COLLECTOR MESSAGES')->name('messages.retry');
    Route::post('/messages/retry-all', [MpesaCollectorMessageManagementController::class, 'retryAll'])->middleware('permission:RETRY MPESA COLLECTOR MESSAGES')->name('messages.retry-all');
    
    // TRANSACTIONS
    Route::get('/transactions', [MpesaCollectorTransactionManagementController::class, 'index'])->middleware('permission:VIEW MPESA COLLECTOR TRANSACTIONS')->name('transactions.index');

    // SYNC HISTORY
    Route::get('/sync-logs', [MpesaCollectorSyncLogManagementController::class, 'index'])->middleware('permission:VIEW MPESA COLLECTOR SYNC LOGS')->name('sync-logs.index');

});



});

Route::middleware(['auth'])->prefix('admin/profile')->name('admin.profile.')->group(function () {
    Route::get('/', [UserProfileController::class, 'show'])->name('show');
    Route::put('/details', [UserProfileController::class, 'updateDetails'])->name('details.update');
    Route::put('/notification-sound', [UserProfileController::class, 'updateSound'])->name('sound.update');
    Route::post('/password/otp', [UserProfileController::class, 'sendPasswordOtp'])->middleware('throttle:5,10')->name('password.otp.send');
    Route::post('/password/otp/verify', [UserProfileController::class, 'verifyPasswordOtp'])->middleware('throttle:10,10')->name('password.otp.verify');
    Route::put('/password', [UserProfileController::class, 'updatePassword'])->middleware('throttle:5,10')->name('password.update');
});



Route::middleware(['auth'])->prefix('admin/system')->group(function () {
    Route::get('/show', [AdminController::class, 'showSystemDetails'])->name('admin.system_details.index');
    Route::get('/add', [AdminController::class, 'addSystemDetails'])->name('admin.system_details.add');
    Route::post('/store', [AdminController::class, 'storeSystemDetails'])->name('admin.system_details.store');
    Route::get('/edit/{id}', [AdminController::class, 'editSystemDetails'])->name('admin.system_details.edit');
    Route::delete('/destroy/{id}', [AdminController::class, 'deleteSystemDetails'])->name('admin.system_details.destroy');
    Route::put('/update/{id}', [AdminController::class, 'updateSystemDetails'])->name('admin.system_details.update');

});



Route::get('/admin/merchandise', function () { return 'Merchandise module route is working.';})->name('admin.merchandise.index');
Route::get('/admin/merchandise/create', function () { return 'Merchandise module route is working.';})->name('admin.merchandise.create');




Route::prefix('admin')->name('admin.')->group(function () {
    // Roles
    Route::resource('/roles', RoleController::class);
    Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');

    // Permissions
    Route::resource('/permissions', PermissionController::class);
    
Route::get('/users/{id}/roles', [AdminController::class, 'editRoles'])->name('users.roles.edit');
    // Assign Role to User
    Route::put('/users/{user}/roles', [AdminController::class, 'updateRoles'])->name('users.roles.update');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Roles
    Route::resource('/pettycash', PettycashController::class);
    Route::post('pettycash/addPayee', [PettyCashController::class, 'addPayee'])->name('pettycash.addPayee');

});



Route::view('/giving-tuesday', 'giving-tuesday.index')
    ->name('giving-tuesday');


Route::get('/giving-tuesday/qr-code', function () {

    $qrCode = QrCode::format('svg')
        ->size(600)
        ->margin(2)
        ->generate(route('giving-tuesday'));

    $download = request()->boolean('download');

    return response($qrCode, 200, [
        'Content-Type' => 'image/svg+xml',
        'Content-Disposition' => ($download ? 'attachment' : 'inline')
            . '; filename="teule-giving-tuesday-qr.svg"',
        'Cache-Control' => 'public, max-age=86400',
    ]);

})->name('giving-tuesday.qr');




Route::get('/home', function () {
    return redirect()->route('admin.index');
})->middleware('auth')->name('home');

