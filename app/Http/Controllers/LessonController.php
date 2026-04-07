<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->paginate(10);
        return view('lessons.index', compact('course', 'lessons'));
    }

    // Global index to select a course and view its lessons
    public function indexGlobal(Request $request)
    {
        $courses = Course::orderBy('name')->get();
        $course = null;
        $lessons = collect();

        if ($request->filled('course_id')) {
            $course = Course::find($request->input('course_id'));
            if ($course) {
                $lessons = $course->lessons()->orderBy('order')->paginate(10)->withQueryString();
            }
        }

        return view('lessons.index_global', compact('courses', 'course', 'lessons'));
    }

    // Existing course-scoped create (when coming from a specific course)
    public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
    }

    // Global create form where user can pick a course first
    public function createGlobal()
    {
        $courses = Course::orderBy('name')->get();
        return view('lessons.create', compact('courses'));
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required',
            'video_url' => 'nullable|url',
            'order'     => 'required|integer|min:0',
        ]);

        $data['course_id'] = $course->id;
        Lesson::create($data);

        return redirect()->route('courses.lessons', $course)
                         ->with('success', 'Thêm bài học thành công!');
    }

    // Store when using the global create form (course selected via select)
    public function storeGlobal(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title'     => 'required|string|max:255',
            'content'   => 'required',
            'video_url' => 'nullable|url',
            'order'     => 'required|integer|min:0',
        ]);

        $course = Course::findOrFail($data['course_id']);

        $data['course_id'] = $course->id;
        Lesson::create($data);

        return redirect()->route('courses.lessons', $course)
                         ->with('success', 'Thêm bài học thành công!');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required',
            'video_url' => 'nullable|url',
            'order'     => 'required|integer|min:0',
        ]);

        $lesson->update($data);

        return redirect()->route('courses.lessons', $course)
                         ->with('success', 'Cập nhật bài học thành công!');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('courses.lessons', $course)
                         ->with('success', 'Xóa bài học thành công!');
    }
}