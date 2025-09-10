<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WarehouseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('stock/{product_id}', [WarehouseController::class, 'show']);

// adjust stock (admin/seller)
Route::post('stock/{product_id}/adjust', [WarehouseController::class, 'adjust'])
    ->middleware(['jwt','role:admin,seller']);

// reserve & release (called by Orders service and users)
Route::post('reserve', [WarehouseController::class, 'reserve'])->middleware('jwt');
Route::post('release', [WarehouseController::class, 'release'])->middleware('jwt');

// admin listing
Route::get('stocks', [WarehouseController::class, 'index'])->middleware(['jwt','role:admin']);
