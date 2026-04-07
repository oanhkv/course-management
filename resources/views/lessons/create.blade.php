@extends('layouts.master')
@section('title', 'Thêm bài học mới')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5>
            @if(isset($course))
                Thêm bài học cho khóa: <strong>{{ $course->name }}</strong>
            @else
                Thêm bài học mới (chọn khóa)
            @endif
        </h5>
    </div>
    <div class="card-body">
        @if(isset($course))
            <form method="POST" action="{{ route('courses.lessons.store', $course) }}">
        @else
            <form method="POST" action="{{ route('lessons.store') }}">
        @endif
            @csrf

            @if(!isset($course))
                <div class="mb-3">
                    <label class="form-label">Chọn khóa <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Chọn khóa --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @include('lessons.form')

            <button type="submit" class="btn btn-primary px-5">Thêm bài học</button>
            @if(isset($course))
                <a href="{{ route('courses.lessons', $course) }}" class="btn btn-secondary">Hủy</a>
            @else
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Hủy</a>
            @endif
        </form>
    </div>
</div>
@endsection