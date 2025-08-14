<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Genre;
use App\Models\Rack;


class StudentController extends Controller
{
    

public function showLoginForm()
{
    return view('login');
}

public function login(Request $request)
{
    $student = Student::where('email', $request->email)->first();

    if ($student && Hash::check($request->password, $student->password)) {
        // تخزين بيانات الطالب في السيشن
        session(['student_id' => $student->id, 'student_name' => $student->name]);
        return redirect()->route('student.index');
    }

    return back()->with('error', 'Invalid email or password');
}

    // عرض الصفحة الرئيسية للطالب
    public function index()
    {
        $authors = Author::all();
        $books = Book::all();
        $borrows = Borrow::all();
        $genres = Genre::all();
        $racks = Rack::all();

        return view('index', compact('authors', 'books', 'borrows', 'genres', 'racks'));
    }

    // عرض صفحة تسجيل الطالب
    public function showRegisterForm()
    {
        return view('student_register');
    }

    // حفظ بيانات الطالب الجديد
    public function store(Request $request)
    {
        // لسه هنضيف كود الحفظ بعدين
    }

    // عرض الطلاب للأدمن
    public function showStudents()
    {
        // لسه هنضيف كود عرض الطلاب بعدين
    }
}
