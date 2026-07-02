<?php

use Illuminate\Support\Facades\Route;
# use App\Http\Controllers\ProductController;
# use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StudentController;

# Route::get('/', [ProductController::class, 'index']);

# Route::resource('products', ProductController::class);

# Route::resource('categories', DepartmentController::class);


Route::get('/departments/create', [DepartmentController::class, 'create'])
    ->name('departments.create');

Route::post('/departments', [DepartmentController::class, 'store'])
    ->name('departments.store');

Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])
    ->name('departments.edit');

Route::put('/departments/{department}', [DepartmentController::class, 'update'])
    ->name('departments.update');

Route::resource('students', StudentController::class);