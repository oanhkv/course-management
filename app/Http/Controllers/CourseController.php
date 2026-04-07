<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['lessons', 'enrollments', 'students'])
            ->withCount(['lessons', 'enrollments'])
            ->when(request('search'), fn($q) => $q->where('name', 'like', '%' . request('search') . '%'))
            ->when(request('status'), fn($q) => $q->where('status', request('status')))
            ->when(request('price_min'), function ($q) {
                if (request('price_max')) {
                    return $q->priceBetween(request('price_min'), request('price_max'));
                }
                return $q->where('price', '>=', request('price_min'));
            })
            ->when(request('price_max') && !request('price_min'), function ($q) {
                return $q->where('price', '<=', request('price_max'));
            })
            ->orderBy(request('sort', 'created_at'), request('order', 'desc'))
            ->paginate(10);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Thêm khóa học thành công!');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function show(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();
        return view('courses.show', compact('course', 'lessons'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu tồn tại
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Cập nhật khóa học thành công!');
    }

    public function destroy(Course $course)
    {
        // Xóa ảnh khi xóa khóa học
        if ($course->image && Storage::disk('public')->exists($course->image)) {
            Storage::disk('public')->delete($course->image);
        }
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Xóa khóa học thành công!');
    }

    public function restore($id)
    {
        Course::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('courses.index')->with('success', 'Khôi phục khóa học thành công!');
    }
}