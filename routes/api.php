<?php

use App\Http\Controllers\CarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group([
    "prefix"=>"cars",
    "controller"=>CarController::class
], function() {
    Route::get("/", "apiGet");
    Route::post("/create", "apiCreate");
    Route::put("/update/{car}", "apiUpdate");
    Route::delete("/delete/{car}", "apiDelete");
});