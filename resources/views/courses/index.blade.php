@extends('layouts.app')

@section('title', 'Course Management')

@section('styles')
<style>
    body {
        background: #0b110e !important;
        color: #e5eae6;
    }

    .management-page,
    .management-page * {
        box-sizing: border-box;
    }

    .management-page {
        position: relative;
        isolation: isolate;
        min-height: calc(100vh - 60px);
        padding: 40px 5% 65px;
        background:
            radial-gradient(ellipse at 85% 0%, rgba(24, 100, 59, .12), transparent 35%),
            #0b110e;
    }

    /* BACKGROUND GLOW */

    .management-page::before,
    .management-page::after {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        filter: blur(100px);
        pointer-events: none;
        z-index: -1;
        opacity: .13;
        animation: ambientFloat 12s ease-in-out infinite alternate;
    }

    .management-page::before {
        top: 100px;
        right: -150px;
        background: #20b96b;
    }

    .management-page::after {
        bottom: 0;
        left: -180px;
        background: #176b42;
        animation-delay: -6s;
    }

    @keyframes ambientFloat {
        0% {
            transform: translate(0, 0) scale(1);
        }
        100% {
            transform: translate(-35px, 45px) scale(1.2);
        }
    }

    .management-container {
        max-width: 1300px;
        margin: auto;
        position: relative;
        z-index: 1;
    }

    /* ENTRANCE ANIMATION */

    @keyframes revealUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-header {
        animation: revealUp .65s ease both;
    }

    .success-alert {
        animation: revealUp .5s ease both;
    }

    .stat-card {
        animation: revealUp .6s ease both;
    }

    .stat-card:nth-child(1) {
        animation-delay: .08s;
    }

    .stat-card:nth-child(2) {
        animation-delay: .17s;
    }

    .stat-card:nth-child(3) {
        animation-delay: .26s;
    }

    .table-panel {
        animation: revealUp .7s ease .3s both;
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
        color: #f1f5f2 !important;
        font-size: 29px;
        font-weight: 700;
        letter-spacing: -.8px;
        margin: 0 0 8px;
    }

    .page-header p {
        color: #89968d !important;
        font-size: 13px;
        margin: 0;
    }

    .btn-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        background: linear-gradient(110deg, #36b96a, #75df99);
        background-size: 200% 100%;
        color: #07150c;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: .3s ease;
        box-shadow: 0 5px 18px rgba(54, 185, 106, .12);
    }

    .btn-create:hover {
        color: #07150c;
        background-position: 100% 0;
        transform: translateY(-3px);
        box-shadow: 0 9px 25px rgba(54, 185, 106, .25);
    }

    .btn-create:active {
        transform: translateY(-1px);
    }

    /* ALERT */

    .success-alert {
        padding: 13px 16px;
        background: #142c1c;
        border: 1px solid #315b3e;
        border-left: 3px solid #43bd73;
        color: #a8e9bc;
        font-size: 12px;
        margin-bottom: 22px;
        border-radius: 5px;
    }

    /* STATISTICS */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 17px;
        margin-bottom: 25px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #152019, #111b16);
        border: 1px solid #26372c;
        border-radius: 7px;
        padding: 21px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: .3s ease;
    }

    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #36b96a, #75df99);
        transition: width .4s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #39744c;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .2),
                    0 0 20px rgba(37, 199, 121, .05);
    }

    .stat-card:hover::before {
        width: 100%;
    }

    .stat-label {
        color: #89968d;
        font-size: 11px;
        margin-bottom: 9px;
    }

    .stat-value {
        color: #edf3ee;
        font-size: 27px;
        font-weight: 700;
        letter-spacing: -.8px;
        font-variant-numeric: tabular-nums;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 20px;
        transition: .3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1) rotate(-5deg);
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

    /* TABLE PANEL */

    .table-panel {
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 7px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(0, 0, 0, .12);
    }

    .panel-header {
        padding: 21px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #28372d;
    }

    .panel-header h2 {
        color: #edf3ee !important;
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
        border-radius: 4px;
        padding: 7px 11px;
        font-size: 11px;
    }

    /* FILTER */

    .filter-section {
        padding: 17px 22px;
        border-bottom: 1px solid #28372d;
    }

    .filter-form {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) 180px 160px auto;
        gap: 10px;
    }

    .filter-input {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        background: #0e1712 !important;
        border: 1px solid #35453a !important;
        border-radius: 5px !important;
        color: #edf3ee !important;
        font-size: 12px;
        outline: none;
        transition: .25s ease;
    }

    .filter-input::placeholder {
        color: #647369;
    }

    .filter-input:focus {
        border-color: #3cbd70 !important;
        box-shadow: 0 0 0 3px rgba(60, 189, 112, .1),
                    0 0 15px rgba(60, 189, 112, .06);
        background: #101c15 !important;
    }

    .filter-input option {
        background: #121b16;
    }

    .filter-buttons {
        display: flex;
        gap: 7px;
    }

    .btn-filter,
    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 16px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: .25s ease;
    }

    .btn-filter {
        background: #1c3927;
        color: #8de4aa;
        border: 1px solid #315b3e;
    }

    .btn-filter:hover {
        background: #285037;
        border-color: #4d9c66;
        transform: translateY(-2px);
    }

    .btn-reset {
        background: transparent;
        color: #9aa89e;
        border: 1px solid #35453a;
    }

    .btn-reset:hover {
        color: white;
        background: #1a251e;
        transform: translateY(-2px);
    }

    /* TABLE */

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .course-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .course-table thead {
        background: #101812;
    }

    .course-table th {
        padding: 15px 17px;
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
        transition: background .25s ease, box-shadow .25s ease;
        animation: rowReveal .45s ease both;
    }

    @keyframes rowReveal {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .course-table tbody tr:nth-child(1) { animation-delay: .04s; }
    .course-table tbody tr:nth-child(2) { animation-delay: .08s; }
    .course-table tbody tr:nth-child(3) { animation-delay: .12s; }
    .course-table tbody tr:nth-child(4) { animation-delay: .16s; }
    .course-table tbody tr:nth-child(5) { animation-delay: .20s; }
    .course-table tbody tr:nth-child(6) { animation-delay: .24s; }
    .course-table tbody tr:nth-child(7) { animation-delay: .28s; }
    .course-table tbody tr:nth-child(8) { animation-delay: .32s; }
    .course-table tbody tr:nth-child(9) { animation-delay: .36s; }
    .course-table tbody tr:nth-child(10) { animation-delay: .40s; }

    .course-table tbody tr:hover {
        background: #19271e;
        box-shadow: inset 3px 0 #3cbd70;
    }

    .course-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* COURSE INFO */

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
        border-radius: 4px;
        overflow: hidden;
        background: #1a2920;
    }

    .course-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .45s ease;
    }

    .course-table tbody tr:hover .course-thumb img {
        transform: scale(1.12);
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
        max-width: 230px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: color .2s;
    }

    .course-table tbody tr:hover .course-name {
        color: #91e5aa;
    }

    .course-id {
        color: #718078;
        font-size: 10px;
    }

    /* CATEGORY */

    .category-label {
        color: #a5cbb0;
        font-size: 11px;
    }

    .instructor-label {
        color: #c4cec7;
        font-size: 11px;
    }

    .price-label {
        color: #85e3a5;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    /* STATUS */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 4px;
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

    .status-published .status-dot {
        box-shadow: 0 0 7px rgba(141, 228, 170, .7);
        animation: statusPulse 2s ease-in-out infinite;
    }

    @keyframes statusPulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .4; }
    }

    /* ACTIONS */

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-buttons form {
        margin: 0;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
        transition: .25s ease;
    }

    .btn-view {
        color: #8de4aa;
        background: #172f20;
        border: 1px solid #315b3e;
    }

    .btn-edit {
        color: #91c9ff;
        background: #172a38;
        border: 1px solid #29465a;
    }

    .btn-delete {
        color: #f49b9b;
        background: #351d20;
        border: 1px solid #593034;
    }

    .btn-view:hover,
    .btn-edit:hover,
    .btn-delete:hover {
        filter: brightness(1.3);
        color: white;
        transform: translateY(-3px);
    }

    .btn-view:active,
    .btn-edit:active,
    .btn-delete:active {
        transform: scale(.94);
    }

    /* EMPTY STATE */

    .empty-state {
        text-align: center;
        padding: 65px 20px;
    }

    .empty-icon {
        font-size: 36px;
        color: #69cf91;
        margin-bottom: 13px;
        animation: emptyFloat 3s ease-in-out infinite;
    }

    @keyframes emptyFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-7px); }
    }

    .empty-state h3 {
        color: #edf3ee !important;
        font-size: 16px;
        margin: 0 0 8px;
    }

    .empty-state p {
        color: #849389;
        font-size: 12px;
        margin: 0 0 20px;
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

    .pagination-section nav {
        display: flex;
        justify-content: flex-end;
    }

    .pagination-section nav div:first-child {
        display: none;
    }

    .pagination-section nav span,
    .pagination-section nav a {
        background: #121b16 !important;
        border-color: #35453a !important;
        color: #aebbb2 !important;
        font-size: 11px !important;
        transition: .2s ease;
    }

    .pagination-section nav a:hover {
        background: #1c3927 !important;
        color: #91e5aa !important;
    }

    .pagination-section nav span[aria-current="page"] span {
        background: #1c3927 !important;
        border-color: #3cbd70 !important;
        color: #91e5aa !important;
    }

    /* RESPONSIVE */

    @media (max-width: 950px) {
        .filter-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 650px) {
        .management-page {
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

        .filter-form {
            grid-template-columns: 1fr;
        }

        .pagination-section {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    /* REDUCE MOTION */

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endsection


@section('content')

<div class="management-page">

    <div class="management-container">

        {{-- HEADER --}}
        <div class="page-header">

            <div>

                <div class="breadcrumb">
                    Dashboard <span>/</span>
                    <strong>Course Management</strong>
                </div>

                <h1>Course Management</h1>

                <p>
                    Kelola seluruh course, informasi pembelajaran,
                    dan status publikasi platform.
                </p>

            </div>

            <a href="{{ route('courses.create') }}" class="btn-create">
                + Tambah Course
            </a>

        </div>


        {{-- SUCCESS ALERT --}}
        @if(session('success'))
            <div class="success-alert">
                {{ session('success') }}
            </div>
        @endif


        {{-- STATISTICS --}}
        <div class="stats-grid">

            <div class="stat-card">

                <div>
                    <div class="stat-label">Total Course</div>

                    <div class="stat-value">
                        {{ \App\Models\Course::count() }}
                    </div>
                </div>

                <div class="stat-icon icon-total">▤</div>

            </div>


            <div class="stat-card">

                <div>
                    <div class="stat-label">Published Course</div>

                    <div class="stat-value">
                        {{ \App\Models\Course::where('is_published', true)->count() }}
                    </div>
                </div>

                <div class="stat-icon icon-published">✓</div>

            </div>


            <div class="stat-card">

                <div>
                    <div class="stat-label">Draft Course</div>

                    <div class="stat-value">
                        {{ \App\Models\Course::where('is_published', false)->count() }}
                    </div>
                </div>

                <div class="stat-icon icon-draft">◷</div>

            </div>

        </div>


        {{-- MANAGEMENT TABLE --}}
        <div class="table-panel">

            <div class="panel-header">

                <div>
                    <h2>Daftar Course</h2>

                    <p>
                        Lihat dan kelola seluruh course yang tersedia.
                    </p>
                </div>

                <div class="panel-count">
                    {{ $courses->total() }} Course
                </div>

            </div>


            {{-- FILTER --}}
            <div class="filter-section">

                <form action="{{ route('courses.index') }}"
                      method="GET"
                      class="filter-form">

                    <input
                        type="text"
                        name="search"
                        class="filter-input"
                        placeholder="Cari nama course atau instruktur..."
                        value="{{ request('search') }}"
                    >


                    <select name="category" class="filter-input">

                        <option value="">Semua Kategori</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>


                    <select name="status" class="filter-input">

                        <option value="">Semua Status</option>

                        <option value="published"
                            {{ request('status') == 'published' ? 'selected' : '' }}>
                            Published
                        </option>

                        <option value="draft"
                            {{ request('status') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                    </select>


                    <div class="filter-buttons">

                        <button type="submit" class="btn-filter">
                            Filter
                        </button>

                        <a href="{{ route('courses.index') }}" class="btn-reset">
                            Reset
                        </a>

                    </div>

                </form>

            </div>


            {{-- TABLE --}}
            <div class="table-responsive">

                <table class="course-table">

                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Kategori</th>
                            <th>Instruktur</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse($courses as $course)

                            <tr>

                                {{-- COURSE --}}
                                <td>

                                    <div class="course-info">

                                        <div class="course-thumb">

                                            @if($course->thumbnail)

                                                <img
                                                    src="{{ asset('storage/' . $course->thumbnail) }}"
                                                    alt="{{ $course->title }}"
                                                >

                                            @else

                                                <div class="thumb-placeholder">
                                                    ▧
                                                </div>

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


                                {{-- CATEGORY --}}
                                <td>
                                    <span class="category-label">
                                        {{ $course->category->name ?? 'Belum dikategorikan' }}
                                    </span>
                                </td>


                                {{-- INSTRUCTOR --}}
                                <td>
                                    <span class="instructor-label">
                                        {{ $course->instructor }}
                                    </span>
                                </td>


                                {{-- PRICE --}}
                                <td>
                                    <span class="price-label">

                                        @if($course->price == 0)
                                            Gratis
                                        @else
                                            Rp{{ number_format($course->price, 0, ',', '.') }}
                                        @endif

                                    </span>
                                </td>


                                {{-- STATUS --}}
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


                                {{-- ACTIONS --}}
                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('courses.show', $course->id) }}"
                                            class="btn-action btn-view"
                                            title="Lihat Detail"
                                        >
                                            ↗
                                        </a>


                                        <a
                                            href="{{ route('courses.edit', $course->id) }}"
                                            class="btn-action btn-edit"
                                            title="Edit Course"
                                        >
                                            ✎
                                        </a>


                                        <form
                                            action="{{ route('courses.destroy', $course->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus course ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-action btn-delete"
                                                title="Hapus Course"
                                            >
                                                ×
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">

                                    <div class="empty-state">

                                        <div class="empty-icon">▤</div>

                                        <h3>Belum Ada Course</h3>

                                        <p>
                                            Belum ada course yang tersedia.
                                            Mulai dengan menambahkan course pertama.
                                        </p>

                                        <a href="{{ route('courses.create') }}"
                                           class="btn-create">
                                            + Tambah Course
                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($courses->hasPages())

                <div class="pagination-section">

                    <div class="pagination-info">
                        Menampilkan {{ $courses->firstItem() }}–{{ $courses->lastItem() }}
                        dari {{ $courses->total() }} course
                    </div>

                    {{ $courses->links() }}

                </div>

            @endif

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const counters = document.querySelectorAll('.stat-value');

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        counters.forEach(counter => {
            const target = parseInt(counter.textContent.trim(), 10) || 0;

            if (reducedMotion || target === 0) {
                counter.textContent = target;
                return;
            }

            const duration = 900;
            const startTime = performance.now();

            counter.textContent = '0';

            function updateCounter(currentTime) {
                const progress = Math.min(
                    (currentTime - startTime) / duration,
                    1
                );

                const easedProgress = 1 - Math.pow(1 - progress, 3);
                const currentValue = Math.floor(target * easedProgress);

                counter.textContent = currentValue.toLocaleString('id-ID');

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString('id-ID');
                }
            }

            requestAnimationFrame(updateCounter);
        });
    });
</script>

@endsection