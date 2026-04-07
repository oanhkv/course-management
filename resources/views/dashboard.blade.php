@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-white h-100" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
            <div class="card-body">
                <i class="fas fa-book fa-3x mb-3"></i>
                <h5>Tổng khóa học</h5>
                <h2 class="fw-bold">{{ $totalCourses ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white h-100" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div class="card-body">
                <i class="fas fa-users fa-3x mb-3"></i>
                <h5>Tổng học viên</h5>
                <h2 class="fw-bold">{{ $totalStudents ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white h-100" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="card-body">
                <i class="fas fa-dollar-sign fa-3x mb-3"></i>
                <h5>Tổng doanh thu</h5>
                <h2 class="fw-bold">{{ number_format($totalRevenue ?? 0) }} ₫</h2>
            </div>
        </div>
    </div>

    <div class="col-12 mt-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5>5 Khóa học mới nhất</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($recentCourses ?? [] as $course)
                    <div class="col-md-4 col-lg-2">
                        <a href="{{ route('courses.show', $course) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 shadow-sm course-card">
                            @if($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}" class="card-img-top" style="height: 140px; object-fit: cover; border-top-left-radius:16px; border-top-right-radius:16px;" alt="">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height:140px; border-top-left-radius:16px; border-top-right-radius:16px;">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                            <div class="card-body p-3">
                                <h6 class="text-truncate mb-2">{{ $course->name }}</h6>
                                <span class="badge {{ $course->status === 'published' ? 'bg-success' : 'bg-warning' }}">{{ $course->status }}</span>
                            </div>
                        </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection