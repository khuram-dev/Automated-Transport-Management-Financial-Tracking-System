<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,VehicleController,DriverController,ClientController,BookingController,TripExpenseController,PaymentController};
Route::redirect('/','/dashboard');
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'showLogin'])->name('login');Route::post('/login',[AuthController::class,'login']);});
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/dashboard',DashboardController::class)->name('dashboard');
 Route::resource('vehicles',VehicleController::class)->except(['show']);
 Route::resource('drivers',DriverController::class)->except(['show']);
 Route::resource('clients',ClientController::class)->except(['show']);
 Route::resource('bookings',BookingController::class);
 Route::patch('/bookings/{booking}/status',[BookingController::class,'updateStatus'])->name('bookings.status');
 Route::resource('expenses',TripExpenseController::class)->except(['show']);
 Route::resource('payments',PaymentController::class)->except(['show']);
});
