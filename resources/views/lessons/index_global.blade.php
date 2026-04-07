@extends('layouts.master')
@section('title', 'Quản lý Bài Học')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4>Quản lý Bài Học</h4>
        <small class="text-muted">Chọn khóa để xem bài học</small>
    </div>
    <a href="{{ route('lessons.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Thêm bài học mới
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <label class="form-label mb-0">Chọn khóa</label>
            </div>
            <div class="col-auto" style="min-width:300px;">
                <select name="course_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Chọn khóa --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ (isset($course) && $course && $course->id == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quản lý Khóa học</a>
            </div>
        </form>
    </div>
</div>

@if(isset($course) && $course)
    @include('lessons.index')
@else
    <div class="card p-4 text-center text-muted">
        Chưa có khóa được chọn.
    </div>
@endif

@endsection
