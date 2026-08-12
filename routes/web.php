<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Admin\ResumeController as AdminResumeController;
use App\Http\Controllers\Admin\ResumeTemplateController;
use App\Http\Controllers\Admin\ResumeEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/resume', [PortfolioController::class, 'resume'])->name('resume');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store')->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/resume', [AdminResumeController::class, 'edit'])->name('resume.edit');
    Route::post('/resume', [AdminResumeController::class, 'update'])->name('resume.update');
    // Admin routes scaffolding for resume templates and entries
    Route::resource('resume-templates', ResumeTemplateController::class);
    Route::get('resume-templates/{resume_template}/export', [ResumeTemplateController::class, 'export'])->name('resume-templates.export');
    Route::resource('resume-entries', ResumeEntryController::class);
    Route::get('resume-entries/{resume_entry}/export', [ResumeEntryController::class, 'export'])->name('resume-entries.export');
    Route::post('resume-entries/{resume_entry}/publish', [ResumeEntryController::class, 'publish'])->name('resume-entries.publish');
    Route::resource('projects', ProjectController::class)->except('show');
});
