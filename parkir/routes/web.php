<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('transactions.index');
});

Route::resource('locations', LocationController::class);
Route::resource('vehicle-types', VehicleTypeController::class);

Route::prefix('transactions')->name('transactions.')->group(function() {
    Route::get('/', [TransactionController::class, 'index'])->name('index');
    Route::get('/view-all', [TransactionController::class, 'viewAll'])->name('view-all');
    Route::post('/entry', [TransactionController::class, 'storeEntry'])->name('store-entry');
    Route::post('/exit', [TransactionController::class, 'storeExit'])->name('store-exit');
    Route::get('/check-capacity', [TransactionController::class, 'checkCapacity'])->name('check-capacity');
});
Route::get('/tickets/{id}/details', [TransactionController::class, 'getTicketDetails'])->name('transactions.get_ticket_details');
Route::get('/tickets/{id}/print', [TransactionController::class, 'printTicket'])->name('transactions.print_ticket');
