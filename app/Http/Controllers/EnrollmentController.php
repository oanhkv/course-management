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

        // Kiểm tra xem sinh viên đã đăng ký khóa học này chưa
        $isEnrolled = Enrollment::where('course_id', $data['course_id'])
                                 ->where('student_id', $student->id)
                                 ->exists();

        if ($isEnrolled) {
            return back()->withInput()->withErrors(['email' => 'Sinh viên này đã đăng ký khóa học này rồi!']);
        }

        Enrollment::create([
            'course_id'  => $data['course_id'],
            'student_id' => $student->id,
        ]);

        return redirect()->route('enrollments.index')
                         ->with('success', 'Đăng ký thành công!');
    }
}