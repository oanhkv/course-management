@extends('layouts.master')
@section('title', 'Thêm khóa học mới')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5>Thêm khóa học mới</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data">
            @csrf
            @include('courses.form')
            <button type="submit" class="btn btn-primary px-5">Lưu khóa học</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection