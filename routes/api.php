<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClearanceController;
use App\Http\Services\ClearanceExport;
use App\Models\Clearance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/clearance', ClearanceController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/export-clearance', function (Request $request) {

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $searchKeyWord = $request->query('searchKeyWord');

        return Excel::download(new ClearanceExport($startDate, $endDate, $searchKeyWord), 'clearance.xlsx');
    });
});
