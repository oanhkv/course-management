@extends('layouts.master')
@section('title', $course->name)

@section('styles')
<style>
.course-header {
    display: flex;
    gap: 20px;
    align-items: center;
}
.course-image { width: 180px; height: 120px; object-fit: cover; border-radius: 12px; }
.lesson-card { border-radius: 12px; overflow: hidden; }
.lesson-thumb { height: 140px; object-fit: cover; }
</style>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <div class="course-header">
            @if($course->image)
                <img src="{{ asset('storage/' . $course->image) }}" class="course-image" alt="">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="width:180px; height:120px; border-radius:12px;">
                    <i class="fas fa-image fa-2x text-muted"></i>
                </div>
            @endif

            <div>
                <h3 class="mb-1">{{ $course->name }}</h3>
                <p class="text-muted mb-1">{{ $course->description }}</p>
                <div>
                    <span class="status-badge badge {{ $course->status == 'published' ? 'bg-success' : 'bg-secondary' }}">{{ $course->status }}</span>
                    <span class="ms-3">{{ $course->lessons()->count() }} bài học</span>
                    <span class="ms-3">{{ $course->enrollments()->count() }} học viên</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Bài học</h5>
    <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">Thêm bài học</a>
</div>

<div class="row g-3">
    @forelse($lessons as $lesson)
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card lesson-card h-100 shadow-sm">
            <div class="p-3" style="height:140px; background:#f8fafc; display:flex; align-items:center; justify-content:center;">
                <i class="fas fa-file-alt fa-3x text-muted"></i>
            </div>
            <div class="card-body">
                <h6 class="mb-2">{{ $lesson->title }}</h6>
                    <p class="text-truncate mb-2">{{ Illuminate\Support\Str::limit(strip_tags($lesson->content), 80) }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">#{{ $lesson->order }}</small>
                    <div>
                        <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa bài học này?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card p-4 text-center text-muted">Khóa học này chưa có bài học nào.</div>
    </div>
    @endforelse
</div>

@endsection
