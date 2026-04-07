@extends('layouts.master')
@section('title', 'Đăng ký khóa học')

@section('content')
<div class="card shadow">
    <div class="card-header bg-white">
        <h5>Đăng ký khóa học cho học viên</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('enrollments.store') }}">
            @csrf
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Chọn khóa học <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Chọn khóa học --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->name }} ({{ number_format($course->price) }} ₫)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-medium">Tên học viên <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" 
                           value="{{ old('name') }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium">Email học viên <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" 
                           value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-5">Đăng ký ngay</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection