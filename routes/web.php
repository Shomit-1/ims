<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\DeviceTypeController;
use App\Http\Controllers\DeviceModelController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Route::get('/truncate-tables', function () {
//     $except = ['migrations', 'users'];

//     // Get all table names from PostgreSQL
//     $tables = DB::select("
//         SELECT tablename FROM pg_tables 
//         WHERE schemaname = 'public'
//     ");

//     Schema::disableForeignKeyConstraints();

//     foreach ($tables as $table) {
//         $name = $table->tablename;

//         if (!in_array($name, $except)) {
//             DB::table($name)->truncate();
//         }
//     }

//     Schema::enableForeignKeyConstraints();

//     return 'All tables truncated except: ' . implode(', ', $except);
// });


// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/run-migrate', function () {
//     if (app()->environment('local')) {
//         Artisan::call('migrate', ['--force' => true]);
//         return 'Migration completed!';
//     }
//     abort(403, 'Unauthorized');
// });

// Route::get('/run-seeder', function () {
//     Artisan::call('db:seed', [
//         '--class' => 'UserSeeder', // replace with actual seeder class
//         '--force' => true
//     ]);

//     return 'Seeder executed!';
// });

// Route::get('/optimize-clear', function () {
//     Artisan::call('optimize:clear');
//     return 'Optimize clear completed!';
// });


Route::get('/',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('login.submit');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/clients', [ClientController::class, 'index'])->name('client.list');
    Route::get('/clients-add', [ClientController::class, 'add'])->name('client.add');
    Route::post('/clients-add', [ClientController::class, 'store'])->name('client.store');
    Route::get('/clients-edit/{id}', [ClientController::class, 'edit'])->name('client.edit');
    Route::post('/clients-edit/{id}', [ClientController::class, 'update'])->name('client.update');

    Route::get('/vendors', [VendorController::class, 'index'])->name('vendor.list');
    Route::get('/vendors-add', [VendorController::class, 'add'])->name('vendor.add');
    Route::post('/vendors-add', [VendorController::class, 'store'])->name('vendor.store');
    Route::get('/vendors-edit/{id}', [VendorController::class, 'edit'])->name('vendor.edit');
    Route::post('/vendors-edit/{id}', [VendorController::class, 'update'])->name('vendor.update');

    Route::get('/device_types', [DeviceTypeController::class, 'index'])->name('device_type.list');
    Route::get('/device_types-add', [DeviceTypeController::class, 'add'])->name('device_type.add');
    Route::post('/device_types-add', [DeviceTypeController::class, 'store'])->name('device_type.store');
    Route::get('/device_types-edit/{id}', [DeviceTypeController::class, 'edit'])->name('device_type.edit');
    Route::post('/device_types-edit/{id}', [DeviceTypeController::class, 'update'])->name('device_type.update');

    Route::get('/device_models', [DeviceModelController::class, 'index'])->name('device_model.list');
    Route::get('/device_models-add', [DeviceModelController::class, 'add'])->name('device_model.add');
    Route::post('/device_models-add', [DeviceModelController::class, 'store'])->name('device_model.store');
    Route::get('/device_models-edit/{id}', [DeviceModelController::class, 'edit'])->name('device_model.edit');
    Route::post('/device_models-edit/{id}', [DeviceModelController::class, 'update'])->name('device_model.update');

    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchase.list');
    Route::get('/purchases-add', [PurchaseController::class, 'add'])->name('purchase.add');
    Route::post('/purchases-add', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('/purchases-edit/{id}', [PurchaseController::class, 'edit'])->name('purchase.edit');
    Route::post('/purchases-edit/{id}', [PurchaseController::class, 'update'])->name('purchase.update');
    Route::post('/check-serial', [PurchaseController::class, 'checkSerial'])->name('check.serial');
    Route::get('/sub-purchases/{purchase_id}', [PurchaseController::class, 'getSubPurchases'])->name('sub-purchases.get');
    Route::get('/get-device-details', [PurchaseController::class, 'getDeviceDetails'])->name('device.getDetails');

    Route::get('/autocomplete/vendor', [SearchController::class, 'vendor_autocomplete'])->name('vendor.autocomplete');
    Route::get('/autocomplete/client', [SearchController::class, 'client_autocomplete'])->name('client.autocomplete');

    Route::get('/device_models_by_type/{type_id}', [DeviceModelController::class, 'getModelsByType'])->name('device_model.getByType');

    Route::get('/sales', [SaleController::class, 'index'])->name('sale.list');
    Route::get('/sales-add', [SaleController::class, 'create'])->name('sale.add');
    Route::post('/sales-add', [SaleController::class, 'store'])->name('sale.store');
    Route::get('/sales-edit/{id}', [SaleController::class, 'edit'])->name('sale.edit');
    Route::post('/sales-edit/{id}', [SaleController::class, 'update'])->name('sale.update');
    Route::get('/sub-sales/{sale_id}', [SaleController::class, 'getSubSales'])->name('sub-sales.get');


});
Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('login')->with('success', 'Logout successful');
})->name('logout');
