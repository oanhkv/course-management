@extends('layouts.master')
@section('title', 'Thêm bài học mới')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5>Thêm bài học cho khóa: <strong>{{ $course->name }}</strong></h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('courses.lessons.store', $course) }}">
            @csrf
            @include('lessons.form')
            
            <button type="submit" class="btn btn-primary px-5">Thêm bài học</button>
            <a href="{{ route('courses.lessons', $course) }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection