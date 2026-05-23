<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RoleController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/student/add', [StudentController::class, 'add'])->name('students.add');
Route::post('/student/store', [StudentController::class, 'store'])->name('students.store');
Route::get('/student/edit/{id}', [StudentController::class, 'edit'])->name('students.edit');
Route::post('/student/update/{id}', [StudentController::class, 'update'])->name('students.update');
Route::get('/student/delete/{id}', [StudentController::class, 'delete'])->name('students.delete');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/course/add', [CourseController::class, 'add'])->name('courses.add');
Route::post('/course/store', [CourseController::class, 'store'])->name('courses.store');
Route::get('/course/edit/{id}', [CourseController::class, 'edit'])->name('courses.edit');
Route::post('/course/update/{id}', [CourseController::class, 'update'])->name('courses.update');
Route::get('/course/delete/{id}', [CourseController::class, 'delete'])->name('courses.delete');

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customer/add', [CustomerController::class, 'add'])->name('customers.add');
Route::post('/customer/store', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customer/edit/{id}', [CustomerController::class, 'edit'])->name('customers.edit');
Route::post('/customer/update/{id}', [CustomerController::class, 'update'])->name('customers.update');
Route::get('/customer/delete/{id}', [CustomerController::class, 'delete'])->name('customers.delete');

Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/company/add', [CompanyController::class, 'add'])->name('companies.add');
Route::post('/company/store', [CompanyController::class, 'store'])->name('companies.store');
Route::get('/company/edit/{id}', [CompanyController::class, 'edit'])->name('companies.edit');
Route::post('/company/update/{id}', [CompanyController::class, 'update'])->name('companies.update');
Route::get('/company/delete/{id}', [CompanyController::class, 'delete'])->name('companies.delete');

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employee/add', [EmployeeController::class, 'add'])->name('employees.add');
Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employee/edit/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::post('/employee/update/{id}', [EmployeeController::class, 'update'])->name('employees.update');
Route::get('/employee/delete/{id}', [EmployeeController::class, 'delete'])->name('employees.delete');

Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/role/add', [RoleController::class, 'add'])->name('roles.add');
Route::post('/role/store', [RoleController::class, 'store'])->name('roles.store');
Route::get('/role/edit/{id}', [RoleController::class, 'edit'])->name('roles.edit');
Route::post('/role/update/{id}', [RoleController::class, 'update'])->name('roles.update');
Route::get('/role/delete/{id}', [RoleController::class, 'delete'])->name('roles.delete');

Route::get('/many', [EmployeeController::class, 'many'])->name('many-to-many');