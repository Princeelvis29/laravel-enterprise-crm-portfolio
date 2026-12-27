<?php
use App\Http\Controllers\{LeadController,SessionController};
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\LocalDemoOnly;

Route::middleware(LocalDemoOnly::class)->group(function(){
Route::get('/',fn()=>redirect()->route('leads.index'));
Route::middleware('guest')->group(function(){
    Route::view('/login','login')->name('login');
    Route::post('/login',[SessionController::class,'login'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function(){
    Route::post('/logout',[SessionController::class,'logout'])->name('logout');
    Route::get('/leads',[LeadController::class,'index'])->name('leads.index');
    Route::post('/leads',[LeadController::class,'store'])->name('leads.store');
    Route::get('/leads/{lead}',[LeadController::class,'show'])->name('leads.show');
    Route::patch('/leads/{lead}',[LeadController::class,'update'])->name('leads.update');
});
});
