<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\API\RRFReferenceAPI;
use App\Http\Controllers\API\ICTRequestFormAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::group(['middleware' => ['auth']], function () {
//         Route::get('/test', function() {
//             dd('testing api');
//         });
//     }
// );

Route::post('/rrf/store', [RRFReferenceAPI::class, 'storeRrfReference']);
Route::get('/ictrequestform/index', [ICTRequestFormAPIController::class, 'index']);
Route::get('/ictrequestform/show', [ICTRequestFormAPIController::class, 'show']);
Route::post('/ictrequestform/store', [ICTRequestFormAPIController::class, 'store']);
Route::post('/rrf/update/{rrf_id}', [RRFReferenceAPI::class, 'update']);

