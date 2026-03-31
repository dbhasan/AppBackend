<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleRightController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PasswordController;

use App\Http\Controllers\ChamberController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\BlockController;


use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;










/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});


Route::prefix('v1')->middleware('verify.cookie')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Role start
    |--------------------------------------------------------------------------
    */
    Route::prefix('role-right')->group(function () {
        Route::get('/get-role', [RoleRightController::class, 'index']);
        Route::post('/store-role', [RoleRightController::class, 'storeRole']);
        Route::put('/update-role/{id}', [RoleRightController::class, 'updateRole']);
        Route::delete('/delete-role/{id}', [RoleRightController::class, 'deleteRole']);


        Route::get('/get-right', [RoleRightController::class, 'indexRight']);
        Route::post('/store-right', [RoleRightController::class, 'storeRight']);
        Route::put('/update-right/{id}', [RoleRightController::class, 'updateRight']);
        Route::delete('/delete-right/{id}', [RoleRightController::class, 'deleteRight']);

        Route::get('/get-role-right', [RoleRightController::class, 'indexRoleRight']);
        Route::get('/specific-role-right', [RoleRightController::class, 'specificRoleRight']);
        Route::post('/update-role-right', [RoleRightController::class, 'updateRoleRights']);
    });

    /*
    |--------------------------------------------------------------------------
    | User Routes following the same pattern
    |--------------------------------------------------------------------------
    */

    Route::get('user-index', [UserController::class, 'indexUser']);
    Route::post('user-insert', [UserController::class, 'storeUser']);
    Route::put('user-update/{id}', [UserController::class, 'updateUser']);
    Route::delete('user-destroy/{id}', [UserController::class, 'destroyUser']);


    /*
     * |--------------------------------------------------------------------------
     * | Password start
     * |--------------------------------------------------------------------------
     */
    Route::get('get-user-by-auth', [PasswordController::class, 'getUserByAuth']);
    Route::post('update-password', [PasswordController::class, 'storePassword']);

    

    /*
    |--------------------------------------------------------------------------
    | Logout start
    |--------------------------------------------------------------------------
    */
    Route::post('/logout', function (Request $request) {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out'])->cookie('auth_token', '', -1, '/', 'localhost', true, true);
    });


    /*
    |--------------------------------------------------------------------------
    | Dashboard Routes
    |--------------------------------------------------------------------------
    */



    /*
    |--------------------------------------------------------------------------
    | Chamber start
    |--------------------------------------------------------------------------
    */
    Route::get('chamber-index', [ChamberController::class, 'indexChamber']);
    Route::post('chamber-insert', [ChamberController::class, 'storeChamber']);
    Route::put('chamber-update/{id}', [ChamberController::class, 'updateChamber']);
    Route::delete('chamber-destroy/{id}', [ChamberController::class, 'destroyChamber']);


    /*
    |--------------------------------------------------------------------------
    | Floor start
    |--------------------------------------------------------------------------
    */
    Route::get('floor-index', [FloorController::class, 'indexFloor']);
    Route::post('floor-insert', [FloorController::class, 'storeFloor']);
    Route::put('floor-update/{id}', [FloorController::class, 'updateFloor']);
    Route::delete('floor-destroy/{id}', [FloorController::class, 'destroyFloor']);

    Route::get('floor-by-chamber', [FloorController::class, 'floorByChamber']);


    /*
    |--------------------------------------------------------------------------
    | Block start
    |--------------------------------------------------------------------------
    */
    Route::get('block-index', [BlockController::class, 'indexBlock']);
    Route::post('block-insert', [BlockController::class, 'storeBlock']);
    Route::put('block-update/{id}', [BlockController::class, 'updateBlock']);
    Route::delete('block-destroy/{id}', [BlockController::class, 'destroyBlock']);


    /*
    |--------------------------------------------------------------------------
    | customer start
    |--------------------------------------------------------------------------
    */

    Route::get('customer-index', [CustomerController::class, 'indexCustomer']);
    Route::post('customer-insert', [CustomerController::class, 'storeCustomer']);
    Route::put('customer-update/{id}', [CustomerController::class, 'updateCustomer']);
    Route::delete('customer-destroy/{id}', [CustomerController::class, 'destroyCustomer']);

    
    /*
    |--------------------------------------------------------------------------
    | supplier start
    |--------------------------------------------------------------------------
    */

    Route::get('supplier-index', [SupplierController::class, 'indexSupplier']);
    Route::post('supplier-insert', [SupplierController::class, 'storeSupplier']);
    Route::put('supplier-update/{id}', [SupplierController::class, 'updateSupplier']);
    Route::delete('supplier-destroy/{id}', [SupplierController::class, 'destroySupplier']);


    

});
