
<?php

use Illuminate\Support\Facades\Route;

Route::view('/dashboard','dashboard');
Route::view('/dashboard_detail','dashboard_detail');
Route::view('/students','students.index');
Route::view('/students/create','students.create');
Route::view('/courses','courses.index');
Route::view('/courses/create','courses.create');
Route::view('/courses/edit','courses.edit');
Route::view('/enrollments','enrollments.index');
Route::view('/enrollments/create','enrollments.create');
Route::view('/enrollments/history','enrollments.history');
Route::view('/schedule','schedule');
Route::view('/schedule_calendar','schedule_calendar');
Route::view('/report','report');
Route::view('/report_warning','report_warning');
Route::view('/profile','profile');
Route::view('/login','login');
Route::view('/register','register');
