<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\InstallationStarlinkController;
use App\Http\Controllers\ThirdPartyBillController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.custom', 'role.access')->group(function () {
    Route::get('/home', [ThirdPartyBillController::class, 'getDataThirdPartyBill'])->name('index');

    Route::resource('devices', DeviceController::class);

    Route::resource('installationStarlink', InstallationStarlinkController::class);
    Route::get('/installation-starlink/history/{account_id}', [InstallationStarlinkController::class, 'showHistory'])->name('installationStarlink.history');

    Route::resource('thirdPartyBill', ThirdPartyBillController::class);
    Route::get('/thirdPartyBill/getByAccountCode/{account_code}', [ThirdPartyBillController::class, 'getByAccountCode'])->name('thirdPartyBill.getByAccountCode');
    Route::get('/customer-history/{account_id}', [ThirdPartyBillController::class, 'getCustomerHistoryByAccountId']);
    Route::get('/device-installations/{account_code}', [ThirdPartyBillController::class, 'getDeviceInstallations']);

    Route::get('rekap-data-starlink', [DeviceController::class, 'viewDataExport'])->name('view.export');
    Route::get('export-data-starlink', [DeviceController::class, 'export'])->name('export');

    Route::get('management-users', [AuthController::class, 'viewRegistration'])->name('management.users.store');
    Route::post('management-users', [AuthController::class, 'storeUser'])->name('management.users');
    Route::post('/management/users/{id}/update', [AuthController::class, 'updateManagementUsers'])->name('management.users.update');
});

// page index
Route::get('/', [AuthController::class, 'viewLogin'])->name('login');
Route::post('/', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

