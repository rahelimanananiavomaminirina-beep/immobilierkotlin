<?php
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/dashboard/agent'));
Route::get('/dashboard/agent', [DashboardController::class, 'agent'])->name('dashboard.agent');
