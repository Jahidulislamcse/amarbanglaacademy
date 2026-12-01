<?php

use App\Http\Controllers\Api\BatchStudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/next-batch/students', [BatchStudentsController::class, 'nextBatchStudents'])
    ->name('api.next-batch.students');

Route::options('/next-batch/students', [BatchStudentsController::class, 'preflight']);
