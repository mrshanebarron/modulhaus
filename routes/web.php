<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/projects', [SiteController::class, 'projects'])->name('projects');
Route::get('/projects/{project:slug}', [SiteController::class, 'project'])->name('project');
Route::get('/why-modules', [SiteController::class, 'whyModules'])->name('why-modules');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'storeInquiry'])->name('contact.store');
