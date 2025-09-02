<?php

use App\Http\Controllers\ChatsController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TaskControler;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('auth', [UserController::class,'authApi']);
Route::post('reg', [UserController::class,'regApi']);

Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/show',[UserController::class, 'show']);
    Route::get('/showUsers',[UserController::class, 'showUsers']);
    Route::get('/showEmployees',[UserController::class, 'showEmployees']);
    Route::get('/showEmployee/{userId}',[UserController::class, 'showEmployee']);
    Route::get('/showDepartaments/{userId}',[UserController::class, 'showDepartaments']);
    
    Route::post('/post', [UserController::class,'postApi']); 
    Route::post('/addChief', [UserController::class, 'addChief']);
    Route::post('/addDepartament',[UserController::class, 'addDepartament']);
    Route::post('/updateDepartament',[UserController::class, 'updateDepartament']);
    Route::post('/addEmployee', [UserController::class, 'addEmployee']);
    Route::post('/upEmployeeTask',[TaskControler::class,'upEmployeeTask']);
    Route::post('/updateUser', [UserController::class, 'updateUser']);
    Route::post('/deleteUser', [UserController::class, 'deleteUser']);
    Route::post('/delDepartament', [UserController::class, 'delDepartament']);
    Route::post('/updatePost', [UserController::class, 'updatePost']); 
    Route::post('/delEmployee', [UserController::class, 'delEmployee']);
    Route::post('/logout', [UserController::class,'logoutApi']);
    
    // Tasks
    
    Route::post('/addTask',[TaskControler::class,'addTask']);
    Route::get('/showTasks/{taskId}',[TaskControler::class, 'showTasks']);
    Route::post('/upTask',[TaskControler::class,'upTask']);
    Route::post('/delTask', [TaskControler::class, 'delTask']);

    // Courses

    Route::post('/addCourse',[CourseController::class, 'addCourse']);
    Route::post('/delCourse',[CourseController::class, 'delCourse']);
    Route::post('/upCourse',[CourseController::class, 'upCourse']);
    Route::get('/showCourse/{courseId}/{userId}',[CourseController::class, 'showCourse']);
});
