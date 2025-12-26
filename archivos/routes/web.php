<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\MessageController; 
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// rutas protegidas para administrador 
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    //  Rutas para Mensajes 
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    //  Rutas para gestionar metricas
    Route::get('/metrics', [AdminManagementController::class, 'metricsIndex'])->name('metrics.index');
    Route::get('/metrics/create', [AdminManagementController::class, 'metricsCreate'])->name('metrics.create');
    Route::post('/metrics', [AdminManagementController::class, 'metricsStore'])->name('metrics.store');
    Route::get('/metrics/{metric}/edit', [AdminManagementController::class, 'metricsEdit'])->name('metrics.edit');
    Route::patch('/metrics/{metric}', [AdminManagementController::class, 'metricsUpdate'])->name('metrics.update');
    Route::delete('/metrics/{metric}', [AdminManagementController::class, 'metricsDestroy'])->name('metrics.destroy');

    //  Rutas para gestionar docentes
    Route::get('/teachers', [AdminManagementController::class, 'teachersIndex'])->name('teachers.index');
    Route::get('/teachers/create', [AdminManagementController::class, 'teachersCreate'])->name('teachers.create');
    Route::post('/teachers', [AdminManagementController::class, 'teachersStore'])->name('teachers.store');
    Route::get('/teachers/{teacher}/edit', [AdminManagementController::class, 'teachersEdit'])->name('teachers.edit');
    Route::patch('/teachers/{teacher}', [AdminManagementController::class, 'teachersUpdate'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [AdminManagementController::class, 'teachersDestroy'])->name('teachers.destroy');

    //  Rutas para gestionar cursos
    Route::get('/courses', [AdminManagementController::class, 'coursesIndex'])->name('courses.index');
    Route::get('/courses/create', [AdminManagementController::class, 'coursesCreate'])->name('courses.create');
    Route::post('/courses', [AdminManagementController::class, 'coursesStore'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminManagementController::class, 'coursesEdit'])->name('courses.edit');
    Route::patch('/courses/{course}', [AdminManagementController::class, 'coursesUpdate'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminManagementController::class, 'coursesDestroy'])->name('courses.destroy');
    Route::get('/courses/{course}/subscriptions', [AdminManagementController::class, 'coursesShowSubscriptions'])->name('courses.subscriptions');

    //  Rutas para gestionar Inscripciones 
    Route::get('subscriptions', [AdminManagementController::class, 'subscriptionsIndex'])->name('subscriptions.index');
    Route::get('subscriptions/create', [AdminManagementController::class, 'subscriptionsCreate'])->name('subscriptions.create');
    Route::post('subscriptions', [AdminManagementController::class, 'subscriptionsStore'])->name('subscriptions.store');
    Route::get('subscriptions/{subscription}/edit', [AdminManagementController::class, 'subscriptionsEdit'])->name('subscriptions.edit');
    Route::put('subscriptions/{subscription}', [AdminManagementController::class, 'subscriptionsUpdate'])->name('subscriptions.update');
    Route::delete('subscriptions/{subscription}', [AdminManagementController::class, 'subscriptionsDestroy'])->name('subscriptions.destroy');
    
    //  Rutas para mis reportes en pdf 
    Route::get('/reports/export/pdf', [AdminManagementController::class, 'reportsPdf'])->name('reports.pdf');
    Route::get('/reports/summary', [AdminManagementController::class, 'reportsSummary'])->name('reports.summary');
    Route::get('/reports', [AdminManagementController::class, 'reportsIndex'])->name('reports.index');
    Route::get('/reports/{evaluation}', [AdminManagementController::class, 'reportsShow'])->name('reports.show');
    Route::delete('/reports', [AdminManagementController::class, 'reportsDestroy'])->name('reports.destroy');
});

// Rutas para el perfil del usuario 
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas para el modulo de mensajeria 
Route::middleware('auth')->group(function () {

    Route::get('/evaluar', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('/evaluar/curso/{course}', [EvaluationController::class, 'create'])->name('evaluations.create');
    Route::post('/evaluar', [EvaluationController::class, 'store'])->name('evaluations.store');
    Route::get('/mis-evaluaciones', [EvaluationController::class, 'myEvaluationsIndex'])->name('user.evaluations.index');
    Route::get('/mis-evaluaciones/{evaluation}', [EvaluationController::class, 'show'])->name('user.evaluations.show');
    Route::get('/profesores', [EvaluationController::class, 'teachersIndex'])->name('user.teachers.index');
    Route::get('/cursos-disponibles', [EvaluationController::class, 'availableCoursesIndex'])->name('courses.available');
    Route::post('/cursos/{course}/enroll', [EvaluationController::class, 'enroll'])->name('courses.enroll');

    //  Rutas para que el usuario envíe mensajes 
    Route::get('/contacto-admin', [MessageController::class, 'create'])->name('messages.create');
    Route::post('/contacto-admin', [MessageController::class, 'store'])->name('messages.store');
});

require __DIR__.'/auth.php';