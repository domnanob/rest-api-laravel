<?php

use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group([
    "prefix" =>"cars",
    "controller" => CarController::class
], function () {
    Route::get('/', "index")->name("cars");
    Route::post('/create', "store")->name("cars.create");
    Route::get('/create', "create_view")->name("cica");
    Route::get('/{car}',  "show")->name("cars.show");
    Route::delete('/{car}', "destroy")->name("cars.delete");
    Route::get('/update/{car}', "update_view")->name("cars.update");
    Route::put('/update/{car}', "update")->name("cars.update");
});

Route::get('/', [CarController::class, "cars"])->name("cars");