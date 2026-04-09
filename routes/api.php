<?php
use App\Http\Controllers\Api\EnrollmentApiController;

Route::post('/enroll',[EnrollmentApiController::class,'store']);
Route::get('/courses',[EnrollmentApiController::class,'myCourses']);
