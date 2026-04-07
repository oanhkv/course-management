@extends('layouts.master')
@section('title', 'Quản lý Bài Học - ' . $course->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4>Bài học của khóa: <strong>{{ $course->name }}</strong></h4>
        <small class="text-muted">Tổng số bài học: {{ $lessons->total() }}</small>
    </div>
    <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Thêm bài học mới
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">Thứ tự</th>
                    <th>Tiêu đề bài học</th>
                    <th>Nội dung</th>
                    <th>Video URL</th>
                    <th width="150">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lessons as $lesson)
                <tr>
                    <td><strong class="text-primary">#{{ $lesson->order }}</strong></td>
                    <td>
                        <strong>{{ $lesson->title }}</strong>
                    </td>
                    <td>
                        <span class="text-truncate d-inline-block" style="max-width: 300px;">
                            {{ Str::limit(strip_tags($lesson->content), 80) }}
                        </span>
                    </td>
                    <td>
                        @if($lesson->video_url)
                            <a href="{{ $lesson->video_url }}" target="_blank" class="text-success">
                                <i class="fas fa-play-circle"></i> Xem video
                            </a>
                        @else
                            <span class="text-muted">Không có</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Xóa bài học này?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Khóa học này chưa có bài học nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $lessons->links() }}
    </div>
</div>

<!-- Nút quay lại -->
<a href="{{ route('courses.index') }}" class="btn btn-secondary mt-3">
    ← Quay lại danh sách khóa học
</a>
@endsection