@extends('layouts.master')
@section('title', 'Danh sách khóa học')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Quản lý Khóa Học</h4>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Thêm khóa học mới
    </a>
</div>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm tên khóa học..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Tất cả trạng thái</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-outline-primary w-100">Lọc</button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên khóa học</th>
                    <th>Giá</th>
                    <th>Bài học</th>
                    <th>Học viên</th>
                    <th>Trạng thái</th>
                    <th width="120">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                <tr>
                    <td>
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" width="65" height="45" style="object-fit: cover; border-radius: 8px;" alt="">
                        @else
                            <i class="fas fa-image text-secondary"></i>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $course->name }}</strong><br>
                        <small class="text-muted">{{ $course->slug }}</small>
                    </td>
                    <td class="fw-bold text-success">{{ number_format($course->price) }} ₫</td>
                    <td>{{ $course->lessons_count ?? 0 }}</td>
                    <td>{{ $course->enrollments_count ?? 0 }}</td>
                    <td>
                        <span class="status-badge badge {{ $course->status == 'published' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">Chưa có khóa học nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $courses->links() }}
    </div>
</div>
@endsection