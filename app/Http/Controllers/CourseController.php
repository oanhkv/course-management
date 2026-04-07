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
    $courses = Course::with(['lessons', 'enrollments', 'students'])  // thêm students
        ->withCount(['lessons', 'enrollments'])
        ->when(request('search'), fn($q) => $q->where('name', 'like', '%' . request('search') . '%'))
        ->when(request('status'), fn($q) => $q->where('status', request('status')))
        ->when(request('price_min'), fn($q) => $q->priceBetween(request('price_min'), request('price_max') ?? 99999999))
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

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            if ($course->image) Storage::disk('public')->delete($course->image);
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Cập nhật khóa học thành công!');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Xóa khóa học thành công!');
    }

    public function restore($id)
    {
        Course::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('courses.index')->with('success', 'Khôi phục khóa học thành công!');
    }
}