<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Engineering\MachineInjectionActivityController;
use App\Http\Controllers\Api\Engineering\MachinePressingActivityController;
use App\Http\Controllers\Api\Engineering\TechnicianActivityController;

// Tambahkan route module engineering di bawah ini

Route::prefix("machine-injection-activities")->group(function () {
    //Route::get("/", [MachineInjectionActivityController::class, "index"]);
    Route::post("/", [MachineInjectionActivityController::class, "store"]);
});

Route::prefix("machine-pressing-activities")->group(function () {
    Route::get("/", [MachinePressingActivityController::class, "index"]);
    Route::post("/", [MachinePressingActivityController::class, "store"]);
    Route::delete("/{id}", [MachinePressingActivityController::class, "destroy"]);
});

Route::prefix("technician-activities")->group(function () {
    Route::get("/", [TechnicianActivityController::class, "index"]);
    Route::post("/", [TechnicianActivityController::class, "store"]);
    Route::delete("/{id}", [TechnicianActivityController::class, "destroy"]);
});
