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

    public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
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