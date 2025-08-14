<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Models\Author;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Genre;
use App\Models\Rack;

// الصفحة الرئيسية
Route::get('/', function () {
    $authors = Author::all();
    $books = Book::all();
    $borrows = Borrow::all();
    $genres = Genre::all();
    $racks = Rack::all();

    return view('index', compact('authors', 'books', 'borrows', 'genres', 'racks'));
})->name('home');

// صفحة تسجيل الطالب
Route::get('/student/register', [StudentController::class, 'showRegisterForm'])->name('student.register.form');
Route::post('/student/register', [StudentController::class, 'store'])->name('student.register');

// صفحة تسجيل الدخول
Route::get('/student/login', [StudentController::class, 'showLoginForm'])->name('student.login.form');
Route::post('/student/login', [StudentController::class, 'login'])->name('student.login');

// صفحة الطالب الرئيسية بعد تسجيل الدخول
Route::get('/student', [StudentController::class, 'index'])->name('student.index');

// صفحة الطلاب للأدمن
Route::get('/admin/students', [StudentController::class, 'index'])->name('admin.students');
Route::get('/admin/students/list', [StudentController::class, 'showStudents'])->name('admin.students.list');
