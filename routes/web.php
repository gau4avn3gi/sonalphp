<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    // return view('welcome');
    return redirect('/test');
});

Route::resource('/test', TestController::class);
Route::get('/get_city', [App\Http\Controllers\TestController::class , 'get_city']);
Route::get('/view', [App\Http\Controllers\TestController::class , 'view']);
Route::get('/download', [App\Http\Controllers\TestController::class , 'export_Pdf']);
// Route::get('/test',function(){
// return view('test');
// });

