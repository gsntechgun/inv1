<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HistoryStockController;
use App\Mail\TestEmail;
use Illuminate\Support\Facades\Mail;

Route::middleware('auth:sanctum')->group(function () {

});