<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\DashboardController;

Route::middleware("auth")->group(function () {

    Route::get("/dashboard", [DashboardController::class, "dashboard"])->name("dashboard");

    Route::controller(CategoryController::class)->prefix("/categories")->name("category.")->group(function () {
        Route::get('/', "index")->name("index");
        Route::post('/store', "store")->name("store");
        Route::get("/delete/{category}", "delete")->name("delete");
    });

        // Route::controller()->prefix()->name()->group();

        Route::controller(ProductController::class)->prefix("/products")->name("product.")->group(function () {
        Route::get('/', "index")->name("index");
        Route::get('/create', "create")->name("create");
        Route::post('/store', "store")->name("store");
        Route::get("/delete/{category}", "delete")->name("delete");
    });

});
