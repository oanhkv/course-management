<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['course', 'student'])->paginate(10);
        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $courses = Course::published()->get();
        return view('enrollments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name'      => 'required|string',
            'email'     => 'required|email',
        ]);

        $student = Student::firstOrCreate(['email' => $data['email']], ['name' => $data['name']]);

        Enrollment::create([
            'course_id'  => $data['course_id'],
            'student_id' => $student->id,
        ]);

        return redirect()->route('enrollments.index')
                         ->with('success', 'Đăng ký thành công!');
    }
}