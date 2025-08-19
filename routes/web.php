<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('filament.admin.auth.login');
});

Route::get('/survey', [SurveyController::class, 'showForm'])->name('survey.form');
Route::post('/survey', [SurveyController::class, 'submitForm'])->name('survey.submit');
