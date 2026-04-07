@extends('layouts.master')
@section('title', 'Sửa bài học')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5>Sửa bài học: {{ $lesson->title }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('courses.lessons.update', [$course, $lesson]) }}">
            @csrf
            @method('PUT')
            @include('lessons.form')
            
            <button type="submit" class="btn btn-primary px-5">Cập nhật bài học</button>
            <a href="{{ route('courses.lessons', $course) }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection