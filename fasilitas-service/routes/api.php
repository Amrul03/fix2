<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\FacilityTypeController;

// Endpoint untuk CRUD data fasilitas/lapangan
Route::apiResource('facilities', FacilityController::class);

// Endpoint untuk melihat ketersediaan jadwal di satu lapangan tertentu
Route::get('facilities/{facility}/schedules', [ScheduleController::class, 'index']);
Route::post('facilities/{facility_id}/schedules', [ScheduleController::class, 'store']);

Route::patch('schedules/{schedule_id}/status', [ScheduleController::class, 'updateStatus']);

Route::post('facility-types', [FacilityTypeController::class, 'store']);
Route::get('facility-types', [FacilityTypeController::class, 'index']); 
Route::delete('facility-types/{id}', [FacilityTypeController::class, 'destroy']); 
Route::put('facility-types/{id}', [FacilityTypeController::class, 'update']);