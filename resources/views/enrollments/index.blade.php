@extends('layouts.master')
@section('title', 'Danh sách Đăng Ký')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Quản lý Đăng Ký Khóa Học</h4>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus me-2"></i>Đăng ký mới
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Học viên</th>
                    <th>Email</th>
                    <th>Khóa học</th>
                    <th>Giá</th>
                    <th>Ngày đăng ký</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $enrollment)
                <tr>
                    <td><strong>{{ $enrollment->student->name }}</strong></td>
                    <td>{{ $enrollment->student->email }}</td>
                    <td>{{ $enrollment->course->name }}</td>
                    <td class="fw-bold text-success">{{ number_format($enrollment->course->price) }} ₫</td>
                    <td>{{ $enrollment->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4">Chưa có học viên đăng ký nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $enrollments->links() }}
    </div>
</div>
@endsection