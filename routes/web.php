<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('dashboard')->group(function () {
    //Route::view('/home', 'cms.parent')->name('dashboard.home');
    Route::get('/home', [TaskController::class, 'index'])->name('dashboard.home');


    Route::get('tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed');
    Route::post('tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
    // Route::get('tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');
    Route::delete('tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');
    Route::resource('/tasks', TaskController::class);
    Route::post('tasks_update/{id}', [TaskController::class, 'update'])->name('tasks.update');
});
