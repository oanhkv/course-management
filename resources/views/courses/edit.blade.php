@extends('layouts.master')
@section('title', 'Sửa khóa học')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5>Sửa khóa học: {{ $course->name }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('courses.update', $course) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('courses.form')
            <button type="submit" class="btn btn-primary px-5">Cập nhật</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection