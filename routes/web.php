<?php

use App\Http\Controllers\ToDoController;
use App\Models\ToDo;
use Illuminate\Support\Facades\Route;

Route::get('/', [ToDoController::class, 'index'])->name('task.index');

Route::get('/add-task', function(){
    return view('add');
})->name('add.task');
Route::post('/add-task', [ToDoController::class, 'store'])->name('add.task.store');

Route::get('task/{id}/edit', [ToDoController::class, 'edit'])->name('edit.task');
Route::put('/edit-task/{id}', [ToDoController::class, 'update'])->name('update.task');

Route::delete('task/{id}/delete', [ToDoController::class, 'delete'])->name('delete.task');
