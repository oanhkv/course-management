<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CourseHub - Quản Lý Khóa Học')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .sidebar {
            background: linear-gradient(180deg, #4f46e5, #312e81);
            min-height: 100vh;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            padding: 12px 20px;
            margin: 4px 8px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white !important;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .status-badge {
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
        }
    </style>
    @yield('styles')
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar text-white col-md-2 p-4">
        <div class="d-flex align-items-center mb-5">
            <i class="fas fa-graduation-cap fa-2x me-3"></i>
            <h4 class="mb-0 fw-bold">CourseHub</h4>
        </div>
        <ul class="nav flex-column gap-1">
            <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            <li><a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"><i class="fas fa-book me-2"></i> Khóa Học</a></li>
            <li><a href="{{ route('lessons.index') }}" class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}"><i class="fas fa-list-ul me-2"></i> Bài Học</a></li>
            <li><a href="{{ route('enrollments.index') }}" class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}"><i class="fas fa-user-graduate me-2"></i> Đăng Ký</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <nav class="navbar navbar-light bg-white shadow-sm px-4 py-3">
            <h5 class="mb-0 fw-semibold">@yield('title')</h5>
        </nav>

        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

<!-- Toast -->
@if (session('success'))
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div class="toast show bg-success text-white" role="alert">
        <div class="toast-body">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        document.querySelectorAll('.toast').forEach(t => t.remove());
    }, 4000);
</script>
@yield('scripts')
</body>
</html>