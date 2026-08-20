<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MarqueeController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoiCalculatorController;
use App\Http\Controllers\EmsCalculatorController;
use App\Http\Controllers\SiteSettingsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\ChatbotProxyController;
use App\Http\Controllers\ReguserController;
use App\Models\SiteSettings;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\DB;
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




















// In routes/web.php
Route::get('/get-shipping-charge', function() {
    $settings = SiteSettings::first();
    return response()->json([
        'shipping_charge' => $settings ? $settings->delivery_charge : 400
    ]);
})->name('shipping.charge');

Route::get('/roi-calculator', [RoiCalculatorController::class, 'show'])->name('roi.calculator');
Route::post('/roi-calculator/submit', [RoiCalculatorController::class, 'submit'])->name('roi.calculator.submit');
Route::post('/calculator/submit', [EmsCalculatorController::class, 'submit'])->name('ems.calculator.submit');

Route::get('/history', [FrontendController::class, 'history']);
Route::get('/goal', [FrontendController::class, 'goal']);
Route::get('/offering', [FrontendController::class, 'offering']);
Route::get('/audit', [FrontendController::class, 'audit']);
Route::get('/case-study', [FrontendController::class, 'case']);
Route::get('/whyems', [FrontendController::class, 'whyems']);
Route::get('/faqs', [FrontendController::class, 'faqs']);
Route::get('/privacy-policy', [FrontendController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/energy_audit', [FrontendController::class, 'eaudit'])->name('energy_audit');
Route::get('/safety', [FrontendController::class, 'safety'])->name('safety');
Route::get('/power-quality-audit', [FrontendController::class, 'pqa'])->name('power-quality-audit');
Route::get('/energy_management_system', [FrontendController::class, 'ems'])->name('ems');
Route::get('/thermography', [FrontendController::class, 'Thermography'])->name('thermography');
Route::get('/ev-charger', [FrontendController::class, 'evCharger'])->name('ev.charger');
Route::get('/ai-ems-prelaunch', [FrontendController::class, 'aiEmsPrelaunch'])->name('ai-ems-prelaunch');


Route::middleware(['auth:customer'])->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});

Route::group(['middleware' => ['auth:customer','auth'], 'prefix'=>'cfcustomer', 'as'=>'cfcustomer.'],function(){
    
    Route::get('/orders', [OrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/orders/{order_number}/show', [OrderController::class, 'show'])->name('customer.orders.show');
    Route::post('/orders/{order_number}/cancel', [OrderController::class, 'cancel'])->name('customer.orders.cancel');
    Route::get('/orders/{order_number}/track', [OrderController::class, 'track'])->name('customer.orders.track');
    Route::get('/orders/{order_number}/invoice', [OrderController::class, 'invoice'])->name('customer.orders.invoice');
    
});
// Route::get('/cfcustomer/dashboard', function () {
//     return view('customer.dashboard');
// })->middleware(['auth:customer'])->name('cfcustomer.dashboard');

// Route::get('/cfcustomer/dashboard', [CustomerDashboardController::class, 'index'])->name('cfcustomer.dashboard')->middleware('auth:customer');

Route::get('/cfcustomer/dashboard', [CustomerDashboardController::class, 'index'])
    ->name('cfcustomer.dashboard')
    ->middleware(['auth:customer', 'customer.verified']);

Route::middleware(['auth:customer'])->prefix('cfcustomer')->name('customer.')->group(function () {
    // Route::get('/form', [OrderController::class, 'create'])->name('customer.orders.index');
    Route::resource('addresses', CustomerAddressController::class)->except(['show']);
    // Route::get('/showaddress', [CustomerAddressController::class, 'showaddress'])->name('cfcustomer.show');
Route::get('/showaddress', [CustomerAddressController::class, 'showaddress'])->name('show');

    Route::post('addresses/{address}/set-default', [CustomerAddressController::class, 'setDefault'])
    ->name('addresses.set-default');

});


// Route::get('/cfadmin/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('cfadmin.dashboard');

    Route::get('/cfadmin/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('cfadmin.dashboard');
    Route::get('/admin/roi-submissions', [DashboardController::class, 'roiSubmissions'])->middleware(['auth', 'verified'])->name('admin.roi.submissions');
    Route::get('/admin/roi-submissions/export', [DashboardController::class, 'exportRoiSubmissions'])->middleware(['auth', 'verified'])->name('admin.roi.submissions.export');
    Route::get('/admin/ems-submissions', [DashboardController::class, 'emsSubmissions'])->middleware(['auth', 'verified'])->name('admin.ems.submissions');
    Route::get('/admin/ems-submissions/export', [DashboardController::class, 'exportEmsSubmissions'])->middleware(['auth', 'verified'])->name('admin.ems.submissions.export');




Route::group([
    'middleware' => ['auth:web'],
    'prefix'     => 'cfadmin',
    'as'         => 'cfadmin.',
], function() {
    // Notifications
    Route::get ('/notifications',               [NotificationController::class, 'index'])
         ->name('notifications.index');
            Route::get ('/notifications/fetch',        [NotificationController::class, 'fetch'])
         ->name('notifications.fetch'); // Add this line
    Route::post('/notifications/mark-as-read',  [NotificationController::class, 'markAsRead'])
         ->name('notifications.markAsRead');
//  Route::post(
//     'admin/notifications/{id}/read',
//     [NotificationController::class, 'markAsReadSingle']
// )->name('notifications.markAsReadSingle');

 Route::post(
    '/notifications/{id}/read',
    [NotificationController::class, 'markAsReadSingle']
)->name('notifications.markAsReadSingle');


    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
         ->name('notifications.markAllAsRead');
    // Route::get ('/notifications/count', function () {
    //     return response()->json([
    //         // 'count' => auth()->user()->unreadNotifications->count()
    //         'count' => auth()->user()->unreadNotifications()->count()
            
    //     ]);
    // })->name('notifications.count');
    
    Route::get('/notifications/count', function () {
    $user = auth('web')->user();

    $isSuperAdmin = $user && method_exists($user, 'hasRole') && $user->hasRole('Super Admin') || $user->hasRole('Admin');

    if ($isSuperAdmin) {
        $count = DB::table('notifications')
            ->whereNull('read_at')
            ->count();
    } else {
        $count = $user->unreadNotifications()->count();
    }

    return response()->json([
        'count' => $count
    ]);
})->name('notifications.count');

Route::post('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
});



    
Route::group(['middleware' => ['auth:web'], 'prefix'=>'cfadmin', 'as'=>'cfadmin.'],function(){













Route::post('/products/{id}/remove-image1', [ProductController::class, 'removeImage1'])->name('products.remove.image1');
Route::post('/products/{id}/remove-image2', [ProductController::class, 'removeImage2'])->name('products.remove.image2');
Route::post('/products/{id}/remove-image3', [ProductController::class, 'removeImage3'])->name('products.remove.image3');




    Route::resource('faqs', FaqController::class);






Route::resource('/commercial', \App\Http\Controllers\CommercialPriceController::class)->except(['show', 'create', 'edit']);
Route::resource('/additional-cost', \App\Http\Controllers\AdditionalCostController::class)->except(['show', 'create', 'edit']);
Route::resource('/roomtype', \App\Http\Controllers\RoomTypeController::class)->except(['show', 'create', 'edit']);





    Route::get('/userregister', [ReguserController::class, 'index'])->name('newuser.register');
    Route::post('/register', [ReguserController::class, 'registeruser'])->name('register.user');
    







    Route::post('/orders/update-status', [AdminOrderController::class, 'updateStatus'])
        ->name('orders.update-status');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');




     Route::get('/orders/{order_number}', [AdminOrderController::class, 'adminshow'])->name('admin.orders.show');
    Route::get('/orders/{order_number}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');



    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/settings', [SiteSettingsController::class, 'edit'])->name('settings.edit');
 Route::put('/site-settings', [SiteSettingsController::class, 'update'])->name('settings.update');

    
Route::resource('products', ProductController::class);
Route::resource('permissions', PermissionController::class);
Route::resource('roles', RoleController::class); // This already includes update route
// OR if you need separate:
Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');

Route::get('/users', [UserController::class, 'index'])->name('admin.index');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.edit');
Route::put('/user/{id}', [UserController::class, 'update'])->name('admin.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('admin.delete');

  
Route::resource('marquees', MarqueeController::class)->except(['show', 'create', 'edit']);
Route::post('marquees/{marquee}/toggle', [MarqueeController::class, 'toggleStatus'])
    ->name('marquees.toggle'); 
    
Route::resource('sliders', SliderController::class)->except(['show', 'create', 'edit']);
Route::post('sliders/{slider}/toggle', [SliderController::class, 'toggleStatus'])->name('sliders.toggle');

Route::resource('partners', PartnerController::class)
    ->except(['show', 'create', 'edit'])
    ->names([
        'index' => 'partners.index',
        'store' => 'partners.store',
        'update' => 'partners.update',
        'destroy' => 'partners.destroy'
    ]);


Route::post('partners/{partner}/toggle', [PartnerController::class, 'toggleStatus'])
    ->name('partners.toggle');
});




Route::get('/add_to_cart', [FrontendController::class, 'carts']);
Route::get('/calculator', [FrontendController::class, 'calculator']);
Route::get('/message-from-management', [FrontendController::class, 'messageFromManagement']);
Route::get('/contact-us', [FrontendController::class, 'contactUs'])->name('contact.us');
Route::redirect('/services', '/offering');

Route::get('/prices', [PriceController::class, 'getAllPrices']);


Route::get('/products', [FrontendController::class, 'products']);
Route::get('/product/{sku}', [FrontendController::class, 'show'])->name('product.show');
// Route::get('/product_item/{id}', [FrontendController::class, 'show'])->name('product.show');


// Route::get('/email-test', [FrontendController::class, 'email']);

Route::get('/', [FrontendController::class, 'index']);








require __DIR__.'/auth.php';
require __DIR__.'/customerauth.php';

Route::get('/run-migration-temp-v3', function() {
    try {
        echo "Running migrations...<br>";
        \Artisan::call('migrate', ['--force' => true]);
        echo "Migration output: <pre>" . \Artisan::call('migrate') . "</pre><br>";
        
        echo "Clearing caches...<br>";
        \Artisan::call('cache:clear');
        \Artisan::call('config:clear');
        \Artisan::call('view:clear');
        echo "Success!";
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage();
    }
});

Route::post('/api/chatbot/chat', [ChatbotProxyController::class, 'proxyChat']);



