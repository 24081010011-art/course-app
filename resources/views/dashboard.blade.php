@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    .dashboard-page {
        min-height: calc(100vh - 60px);
        padding: 40px 5% 65px;
        background:
            radial-gradient(ellipse at 85% 0%, rgba(24, 100, 59, .12), transparent 35%),
            #0b110e;
        color: #e5eae6;
    }

    .dashboard-container {
        max-width: 1300px;
        margin: 0 auto;
    }

    /* HEADER */

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 30px;
    }

    .breadcrumb {
        font-size: 12px;
        color: #829087;
        margin-bottom: 12px;
    }

    .breadcrumb span {
        margin: 0 8px;
        color: #46544b;
    }

    .breadcrumb strong {
        color: #69cf91;
        font-weight: 500;
    }

    .page-header h1 {
        color: #f1f5f2;
        font-size: 29px;
        font-weight: 700;
        letter-spacing: -.8px;
        margin: 0 0 8px;
    }

    .page-header p {
        color: #89968d;
        font-size: 13px;
        margin: 0;
    }

    .date-label {
        color: #829087;
        font-size: 11px;
        white-space: nowrap;
        padding: 10px 14px;
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 4px;
    }

    /* WELCOME */

    .welcome-panel {
        position: relative;
        overflow: hidden;
        padding: 25px 27px;
        margin-bottom: 25px;
        background: linear-gradient(110deg, #14251a, #172c20 65%, #1c3827);
        border: 1px solid #315b3e;
        border-radius: 6px;
    }

    .welcome-panel::after {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: rgba(91, 205, 129, .07);
        right: -50px;
        top: -105px;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
    }

    .welcome-label {
        color: #69cf91;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .welcome-panel h2 {
        color: #edf3ee;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .welcome-panel p {
        color: #a0b1a5;
        font-size: 12px;
        margin: 0;
        line-height: 1.7;
    }

    /* STATISTICS */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 17px;
        margin-bottom: 35px;
    }

    .stat-card {
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 6px;
        padding: 19px 21px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: .2s ease;
    }

    .stat-card:hover {
        border-color: #477c54;
        transform: translateY(-2px);
    }

    .stat-label {
        color: #89968d;
        font-size: 11px;
        margin-bottom: 9px;
    }

    .stat-value {
        color: #edf3ee;
        font-size: 25px;
        font-weight: 700;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        font-size: 19px;
    }

    .icon-total {
        background: #1d3827;
        color: #8de4aa;
    }

    .icon-published {
        background: #172f27;
        color: #64d6a1;
    }

    .icon-draft {
        background: #30291b;
        color: #d6b56d;
    }

    /* SECTION */

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 17px;
    }

    .section-header h2 {
        color: #edf3ee;
        font-size: 16px;
        font-weight: 650;
        margin: 0 0 5px;
    }

    .section-header p {
        color: #829087;
        font-size: 11px;
        margin: 0;
    }

    /* BUTTON */

    .btn-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        background: linear-gradient(110deg, #36b96a, #75df99);
        color: #07150c;
        text-decoration: none;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-create:hover {
        color: #07150c;
        background: linear-gradient(110deg, #29a85b, #5bce82);
        transform: translateY(-2px);
    }

    /* FILTER */

    .course-filter {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 17px;
        flex-wrap: wrap;
    }

    .filter-link {
        display: inline-flex;
        align-items: center;
        padding: 9px 15px;
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 4px;
        color: #89968d;
        font-size: 11px;
        text-decoration: none;
        transition: all .22s ease;
    }

    .filter-link:hover {
        color: #8de4aa;
        border-color: #477c54;
        background: #17251b;
        transform: translateY(-2px);
    }

    .filter-link.active {
        background: #1c3927;
        border-color: #438b58;
        color: #8de4aa;
        font-weight: 700;
    }

    /* TABLE */

    .table-panel {
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 6px;
        overflow: hidden;
        animation: panelEnter .35s ease both;
    }

    .panel-header {
        padding: 21px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #28372d;
    }

    .panel-header h2 {
        color: #edf3ee;
        font-size: 16px;
        font-weight: 650;
        margin: 0 0 5px;
    }

    .panel-header p {
        color: #829087;
        font-size: 11px;
        margin: 0;
    }

    .panel-count {
        color: #8de4aa;
        background: #1c3927;
        border: 1px solid #315b3e;
        border-radius: 3px;
        padding: 6px 10px;
        font-size: 11px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .course-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .course-table thead {
        background: #101812;
    }

    .course-table th {
        padding: 14px 17px;
        text-align: left;
        color: #829087;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #28372d;
    }

    .course-table td {
        padding: 15px 17px;
        border-bottom: 1px solid #25342a;
        color: #c4cec7;
        font-size: 12px;
        vertical-align: middle;
    }

    .course-table tbody tr {
        transition: background .2s ease;
    }

    .course-table tbody tr:hover {
        background: #17231b;
    }

    .course-table tbody tr:last-child td {
        border-bottom: none;
    }

    .course-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 240px;
    }

    .course-thumb {
        width: 76px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 3px;
        overflow: hidden;
        background: #1a2920;
    }

    .course-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .thumb-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #80c997;
        font-size: 18px;
        background: linear-gradient(135deg, #14251a, #203b29);
    }

    .course-name {
        color: #e8efe9;
        font-size: 12px;
        font-weight: 650;
        margin-bottom: 5px;
    }

    .course-id {
        color: #718078;
        font-size: 10px;
    }

    .price-label {
        color: #85e3a5;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 3px;
        font-size: 10px;
        white-space: nowrap;
    }

    .status-published {
        background: #173322;
        border: 1px solid #315b3e;
        color: #8de4aa;
    }

    .status-draft {
        background: #30291b;
        border: 1px solid #59482b;
        color: #ddc184;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .detail-link {
        color: #69cf91;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .detail-link:hover {
        color: #a0e8b5;
    }

    /* PAGINATION */

    .pagination-section {
        padding: 17px 22px;
        border-top: 1px solid #28372d;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .pagination-info {
        color: #829087;
        font-size: 11px;
    }

    .custom-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-item {
        min-width: 32px;
        height: 32px;
        padding: 0 9px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: 1px solid #2b3b30;
        border-radius: 4px;
        background: #121b16;
        color: #a3b0a7;
        font-size: 11px;
        text-decoration: none;
        transition: all .22s ease;
    }

    .pagination-item:hover:not(.disabled):not(.active) {
        color: #8de4aa;
        border-color: #5bc47b;
        background: #1a2b20;
        transform: translateY(-2px);
    }

    .pagination-item.active {
        color: #08150d;
        background: #70d994;
        border-color: #70d994;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(70, 190, 110, .12);
    }

    .pagination-item.disabled {
        opacity: .3;
        pointer-events: none;
    }

    .pagination-item.arrow {
        font-size: 16px;
    }

    /* EMPTY */

    .empty-state {
        text-align: center;
        padding: 65px 20px;
    }

    .empty-icon {
        font-size: 36px;
        color: #69cf91;
        margin-bottom: 13px;
    }

    .empty-state h3 {
        color: #edf3ee;
        font-size: 16px;
        margin: 0 0 8px;
    }

    .empty-state p {
        color: #849389;
        font-size: 12px;
        margin: 0 0 20px;
    }

    /* STUDENT COURSE */

    .student-course-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 17px;
    }

    .student-course-card {
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 6px;
        overflow: hidden;
        transition: .2s;
    }

    .student-course-card:hover {
        border-color: #3c8051;
        transform: translateY(-3px);
    }

    .student-course-image {
        width: 100%;
        height: 155px;
        object-fit: cover;
        display: block;
        background: #1a2920;
    }

    .student-course-placeholder {
        height: 155px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #14251a, #203b29);
        color: #80c997;
        font-size: 28px;
    }

    .student-course-body {
        padding: 17px;
    }

    .student-course-level {
        display: inline-block;
        color: #8de4aa;
        background: #1c3927;
        padding: 5px 8px;
        border-radius: 3px;
        font-size: 10px;
        margin-bottom: 10px;
    }

    .student-course-body h3 {
        color: #e8efe9;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.5;
        margin: 0 0 8px;
        min-height: 39px;
    }

    .student-course-instructor {
        color: #829087;
        font-size: 11px;
        margin-bottom: 14px;
    }

    .student-course-footer {
        padding-top: 12px;
        border-top: 1px solid #28372d;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* ANIMATION */

    @keyframes panelEnter {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */

    @media(max-width: 900px) {
        .student-course-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 650px) {
        .dashboard-page {
            padding: 25px 15px 45px;
        }

        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .student-course-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination-section {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')

<div class="dashboard-page">
<div class="dashboard-container">

    @if(auth()->user()->role === 'admin')

        {{-- HEADER --}}

        <div class="page-header">
            <div>
                <div class="breadcrumb">
                    Dashboard <span>/</span>
                    <strong>Overview</strong>
                </div>

                <h1>Dashboard</h1>

                <p>
                    Selamat datang kembali, {{ auth()->user()->name }}.
                    Pantau dan kelola platform CourseHub.
                </p>
            </div>

            <div class="date-label">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        {{-- WELCOME --}}

        <div class="welcome-panel">
            <div class="welcome-content">
                <div class="welcome-label">Administrator Workspace</div>
                <h2>Kelola pembelajaran dalam satu tempat.</h2>
                <p>
                    Pantau course, atur publikasi materi,
                    dan kembangkan katalog pembelajaran CourseHub.
                </p>
            </div>
        </div>

        {{-- STATISTICS --}}

        <div class="stats-grid">

            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Course</div>
                    <div class="stat-value">{{ $totalCourses }}</div>
                </div>
                <div class="stat-icon icon-total">▤</div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Published Course</div>
                    <div class="stat-value">{{ $publishedCourses }}</div>
                </div>
                <div class="stat-icon icon-published">✓</div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Draft Course</div>
                    <div class="stat-value">{{ $draftCourses }}</div>
                </div>
                <div class="stat-icon icon-draft">◷</div>
            </div>

        </div>

        {{-- COURSE HEADER --}}

        <div class="section-header">
            <div>
                <h2>Course Terbaru</h2>
                <p>Daftar course yang terakhir ditambahkan ke platform.</p>
            </div>

            <a href="{{ route('courses.create') }}" class="btn-create">
                + Tambah Course
            </a>
        </div>

        {{-- FILTER --}}

        <div class="course-filter">

            <a href="{{ route('dashboard') }}"
               class="filter-link {{ !request('status') ? 'active' : '' }}">
                Semua Course
            </a>

            <a href="{{ route('dashboard', ['status' => 'published']) }}"
               class="filter-link {{ request('status') === 'published' ? 'active' : '' }}">
                Published
            </a>

            <a href="{{ route('dashboard', ['status' => 'draft']) }}"
               class="filter-link {{ request('status') === 'draft' ? 'active' : '' }}">
                Draft
            </a>

        </div>

        {{-- COURSE TABLE --}}

        <div class="table-panel">

            <div class="panel-header">
                <div>
                    <h2>Daftar Course</h2>
                    <p>Lihat dan kelola course yang tersedia.</p>
                </div>

                <div class="panel-count">
                    {{ $courses->total() }} Course
                </div>
            </div>

            @if($courses->count())

                <div class="table-responsive">
                    <table class="course-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Instruktur</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($courses as $course)
                                <tr>
                                    <td>
                                        <div class="course-info">
                                            <div class="course-thumb">
                                                @if($course->thumbnail)
                                                    <img
                                                        src="{{ asset('storage/' . $course->thumbnail) }}"
                                                        alt="{{ $course->title }}">
                                                @else
                                                    <div class="thumb-placeholder">▧</div>
                                                @endif
                                            </div>

                                            <div>
                                                <div class="course-name">
                                                    {{ $course->title }}
                                                </div>
                                                <div class="course-id">
                                                    Course #{{ $course->id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $course->instructor }}</td>

                                    <td>
                                        <span class="price-label">
                                            @if($course->price == 0)
                                                Gratis
                                            @else
                                                Rp{{ number_format($course->price, 0, ',', '.') }}
                                            @endif
                                        </span>
                                    </td>

                                    <td>
                                        @if($course->is_published)
                                            <span class="status-badge status-published">
                                                <span class="status-dot"></span>
                                                Published
                                            </span>
                                        @else
                                            <span class="status-badge status-draft">
                                                <span class="status-dot"></span>
                                                Draft
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('courses.show', $course->id) }}"
                                           class="detail-link">
                                            Detail →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}

                <div class="pagination-section">

                    <div class="pagination-info">
                        Menampilkan {{ $courses->firstItem() ?? 0 }}
                        – {{ $courses->lastItem() ?? 0 }}
                        dari {{ $courses->total() }} course
                    </div>

                    @if($courses->lastPage() > 1)
                        <div class="custom-pagination">

                            <a href="{{ $courses->previousPageUrl() ?? '#' }}"
                               class="pagination-item arrow {{ $courses->onFirstPage() ? 'disabled' : '' }}">
                                ‹
                            </a>

                            @php
                                $startPage = max(1, $courses->currentPage() - 2);
                                $endPage = min($courses->lastPage(), $courses->currentPage() + 2);
                            @endphp

                            @if($startPage > 1)
                                <a href="{{ $courses->url(1) }}"
                                   class="pagination-item">1</a>

                                @if($startPage > 2)
                                    <span class="pagination-info">...</span>
                                @endif
                            @endif

                            @foreach($courses->getUrlRange($startPage, $endPage) as $page => $url)
                                <a href="{{ $url }}"
                                   class="pagination-item {{ $courses->currentPage() == $page ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            @endforeach

                            @if($endPage < $courses->lastPage())
                                @if($endPage < $courses->lastPage() - 1)
                                    <span class="pagination-info">...</span>
                                @endif

                                <a href="{{ $courses->url($courses->lastPage()) }}"
                                   class="pagination-item">
                                    {{ $courses->lastPage() }}
                                </a>
                            @endif

                            <a href="{{ $courses->nextPageUrl() ?? '#' }}"
                               class="pagination-item arrow {{ !$courses->hasMorePages() ? 'disabled' : '' }}">
                                ›
                            </a>

                        </div>
                    @endif

                </div>

            @else

                <div class="empty-state">
                    <div class="empty-icon">▤</div>
                    <h3>Belum Ada Course</h3>
                    <p>Belum ada course pada kategori yang dipilih.</p>

                    @if(request('status'))
                        <a href="{{ route('dashboard') }}" class="btn-create">
                            Lihat Semua Course
                        </a>
                    @else
                        <a href="{{ route('courses.create') }}" class="btn-create">
                            + Tambah Course
                        </a>
                    @endif
                </div>

            @endif

        </div>

    @else

        {{-- STUDENT HEADER --}}

        <div class="page-header">
            <div>
                <div class="breadcrumb">
                    Dashboard <span>/</span>
                    <strong>Overview</strong>
                </div>

                <h1>Dashboard</h1>

                <p>
                    Selamat datang, {{ auth()->user()->name }}.
                    Temukan pembelajaran yang sesuai dengan minatmu.
                </p>
            </div>

            <div class="date-label">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="welcome-panel">
            <div class="welcome-content">
                <div class="welcome-label">Your Learning Space</div>
                <h2>Mulai perjalanan belajarmu bersama CourseHub.</h2>
                <p>
                    Jelajahi berbagai course dan kembangkan
                    kemampuanmu melalui pembelajaran yang terarah.
                </p>
            </div>
        </div>

        {{-- STUDENT STATISTICS --}}

        <div class="stats-grid">

            <div class="stat-card">
                <div>
                    <div class="stat-label">Course Tersedia</div>
                    <div class="stat-value">{{ $publishedCourses }}</div>
                </div>
                <div class="stat-icon icon-total">▤</div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Course Gratis</div>
                    <div class="stat-value">{{ $freeCourses }}</div>
                </div>
                <div class="stat-icon icon-published">✓</div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Instruktur</div>
                    <div class="stat-value">{{ $instructorCount }}</div>
                </div>
                <div class="stat-icon icon-draft">♙</div>
            </div>

        </div>

        <div class="section-header">
            <div>
                <h2>Course Pilihan</h2>
                <p>Temukan materi pembelajaran yang tersedia di CourseHub.</p>
            </div>
        </div>

        @if($availableCourses->count())

            <div class="student-course-grid">

                @foreach($availableCourses as $course)

                    <div class="student-course-card">

                        <a href="{{ route('courses.show', $course->id) }}">
                            @if($course->thumbnail)
                                <img
                                    src="{{ asset('storage/' . $course->thumbnail) }}"
                                    class="student-course-image"
                                    alt="{{ $course->title }}">
                            @else
                                <div class="student-course-placeholder">▧</div>
                            @endif
                        </a>

                        <div class="student-course-body">

                            <span class="student-course-level">
                                {{ $course->level ?? 'Umum' }}
                            </span>

                            <h3>{{ $course->title }}</h3>

                            <div class="student-course-instructor">
                                Oleh {{ $course->instructor }}
                            </div>

                            <div class="student-course-footer">
                                <span class="price-label">
                                    @if($course->price == 0)
                                        Gratis
                                    @else
                                        Rp{{ number_format($course->price, 0, ',', '.') }}
                                    @endif
                                </span>

                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="detail-link">
                                    Lihat Detail →
                                </a>
                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

            {{-- STUDENT PAGINATION --}}

            @if($availableCourses->lastPage() > 1)
                <div class="pagination-section" style="margin-top:20px;">

                    <div class="pagination-info">
                        Menampilkan {{ $availableCourses->firstItem() }}
                        – {{ $availableCourses->lastItem() }}
                        dari {{ $availableCourses->total() }} course
                    </div>

                    <div class="custom-pagination">

                        <a href="{{ $availableCourses->previousPageUrl() ?? '#' }}"
                           class="pagination-item arrow {{ $availableCourses->onFirstPage() ? 'disabled' : '' }}">
                            ‹
                        </a>

                        @foreach($availableCourses->getUrlRange(
                            max(1, $availableCourses->currentPage() - 2),
                            min($availableCourses->lastPage(), $availableCourses->currentPage() + 2)
                        ) as $page => $url)

                            <a href="{{ $url }}"
                               class="pagination-item {{ $availableCourses->currentPage() == $page ? 'active' : '' }}">
                                {{ $page }}
                            </a>

                        @endforeach

                        <a href="{{ $availableCourses->nextPageUrl() ?? '#' }}"
                           class="pagination-item arrow {{ !$availableCourses->hasMorePages() ? 'disabled' : '' }}">
                            ›
                        </a>

                    </div>
                </div>
            @endif

        @else

            <div class="table-panel">
                <div class="empty-state">
                    <div class="empty-icon">▤</div>
                    <h3>Belum Ada Course</h3>
                    <p>Course akan muncul di sini setelah dipublikasikan oleh Admin.</p>
                </div>
            </div>

        @endif

    @endif

</div>
</div>

@endsection