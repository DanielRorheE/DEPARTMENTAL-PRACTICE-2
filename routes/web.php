<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('equipment.index'));

require __DIR__.'/auth.php';

/*
 * Every inventory and report page requires both a session and the seeded
 * administrator flag. Equipment uses the standard resource routes; reports
 * and both exports are explicitly named.
 */
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('equipment', EquipmentController::class);

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('reports/excel', [ReportController::class, 'excel'])->name('reports.excel');
});
