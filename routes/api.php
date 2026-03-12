<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeController;
Route::get('/employees',[EmployeeController::class,'index']);
Route::post('/employees',[EmployeeController::class,'store']);
Route::post('/payroll/{id}',[EmployeeController::class,'payroll']);

