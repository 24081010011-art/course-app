@extends('layouts.app')

@section('title', 'Dashboard Peserta')

@section('styles')
<style>
    .student-dashboard {
        min-height: calc(100vh - 60px);
        padding: 38px 5% 70px;
        background:
            radial-gradient(ellipse at 90% 0%, rgba(42, 145, 82, .12), transparent 32%),
            #0b110e;
        color: #e8efe9;
    }

    .student-container {
        max-width: 1300px;
        margin: auto;
    }

    /* HEADER */

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 27px;
    }

    .breadcrumb {
        font-size: 11px;
        color: #77877c;
        margin-bottom: 12px;
    }

    .breadcrumb span {
        margin: 0 8px;
        color: #405047;
    }

    .breadcrumb strong {
        color: #79d99a;
        font-weight: 600;
    }

    .dashboard-heading h1 {
        color: #f0f5f1;
        font-size: 29px;
        font-weight: 750;
        letter-spacing: -.8px;
        margin: 0 0 7px;
    }

    .dashboard-heading p {
        color: #89968d;
        font-size: 12px;
        margin: 0;
    }

    .date-label {
        padding: 10px 14px;
        background: #121b16;
        border: 1px solid #293a2e;
        border-radius: 5px;
        color: #a4b2a8;
        font-size: 11px;
        white-space: nowrap;
    }

    /* HERO */

    .learning-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 30px;
        padding: 32px 35px;
        margin-bottom: 24px;
        background:
            linear-gradient(115deg, #14291c 0%, #193b27 55%, #1c4b30 100%);
        border: 1px solid #315e40;
        border-radius: 9px;
        animation: fadeUp .5s ease both;
    }

    .learning-hero::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(146, 231, 166, .12);
        border-radius: 50%;
        right: 80px;
        top: -190px;
    }

    .learning-hero::after {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        background: rgba(108, 220, 139, .07);
        border-radius: 50%;
        right: -70px;
        bottom: -160px;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 620px;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #8de4aa;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 13px;
    }

    .hero-label::before {
        content: '';
        width: 7px;
        height: 7px;
        background: #77df99;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(119, 223, 153, .6);
    }

    .hero-content h2 {
        color: #f0f7f1;
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -.6px;
        line-height: 1.35;
        margin: 0 0 10px;
    }

    .hero-content p {
        color: #afc4b5;
        font-size: 12px;
        line-height: 1.8;
        margin: 0 0 22px;
    }

    .hero-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 17px;
        background: #79dc99;
        color: #102117;
        text-decoration: none;
        font-size: 11px;
        font-weight: 750;
        border-radius: 5px;
        transition: .25s ease;
    }

    .hero-button:hover {
        background: #a0edb5;
        color: #102117;
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(0, 0, 0, .18);
    }

    .hero-decoration {
        position: relative;
        z-index: 1;
        width: 150px;
        height: 150px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(164, 236, 180, .23);
        border-radius: 50%;
        background: rgba(255, 255, 255, .035);
        box-shadow: 0 0 50px rgba(86, 190, 112, .1);
    }

    .hero-decoration-inner {
        width: 112px;
        height: 112px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(145deg, #2a7544, #19452b);
        color: #b3f0c2;
        font-size: 43px;
    }

    /* OVERVIEW */

    .overview-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 30px;
    }

    .overview-card {
        position: relative;
        overflow: hidden;
        padding: 19px 20px;
        background: #121b16;
        border: 1px solid #283a2e;
        border-radius: 7px;
        transition: .25s ease;
    }

    .overview-card:hover {
        transform: translateY(-4px);
        border-color: #4d895d;
        background: #15221a;
    }

    .overview-card::after {
        content: '';
        position: absolute;
        width: 75px;
        height: 75px;
        right: -30px;
        bottom: -35px;
        background: rgba(91, 200, 124, .055);
        border-radius: 50%;
    }

    .overview-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .overview-label {
        color: #91a095;
        font-size: 11px;
    }

    .overview-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 16px;
    }

    .overview-icon.green {
        background: #1b3925;
        color: #8de4aa;
    }

    .overview-icon.blue {
        background: #1b3035;
        color: #82cbd0;
    }

    .overview-icon.gold {
        background: #332e20;
        color: #ddc17e;
    }

    .overview-icon.purple {
        background: #30263a;
        color: #c3a3e5;
    }

    .overview-value {
        color: #f0f5f1;
        font-size: 27px;
        font-weight: 750;
        letter-spacing: -.7px;
    }

    .overview-caption {
        color: #738178;
        font-size: 10px;
        margin-top: 4px;
    }

    /* MAIN GRID */

    .learning-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.8fr) minmax(260px, .85fr);
        gap: 20px;
        align-items: start;
    }

    .content-panel {
        background: #121b16;
        border: 1px solid #283a2e;
        border-radius: 7px;
        overflow: hidden;
        margin-bottom: 20px;
        animation: fadeUp .55s ease both;
    }

    .panel-heading {
        padding: 20px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #293a2e;
    }

    .panel-heading h3 {
        color: #edf3ee;
        font-size: 14px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .panel-heading p {
        color: #829087;
        font-size: 10px;
        margin: 0;
    }

    .panel-link {
        color: #83d99d;
        text-decoration: none;
        font-size: 10px;
        font-weight: 650;
        white-space: nowrap;
        transition: .2s;
    }

    .panel-link:hover {
        color: #b0f0c0;
    }

    /* COURSE PROGRESS */

    .course-progress-list {
        padding: 5px 20px;
    }

    .progress-course {
        display: flex;
        gap: 16px;
        padding: 19px 0;
        border-bottom: 1px solid #26362b;
        transition: .2s;
    }

    .progress-course:last-child {
        border-bottom: none;
    }

    .progress-course:hover {
        padding-left: 5px;
    }

    .progress-thumbnail {
        width: 125px;
        height: 91px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 5px;
        background: #1b2c21;
    }

    .progress-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .thumbnail-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #193522, #294c32);
        color: #8bd9a2;
        font-size: 25px;
    }

    .progress-detail {
        flex: 1;
        min-width: 0;
    }

    .progress-course-category {
        color: #82d69b;
        font-size: 9px;
        font-weight: 650;
        margin-bottom: 7px;
    }

    .progress-course-title {
        color: #e8efe9;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
        margin: 0 0 5px;
    }

    .progress-course-instructor {
        color: #849188;
        font-size: 10px;
        margin-bottom: 13px;
    }

    .progress-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        color: #94a198;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .progress-percentage {
        color: #8de4aa;
        font-weight: 750;
    }

    .progress-track {
        width: 100%;
        height: 5px;
        background: #26362b;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #35a85e, #86e2a3);
        border-radius: 10px;
        transition: width 1s ease;
    }

    .progress-course-action {
        display: flex;
        align-items: flex-end;
        flex-shrink: 0;
    }

    .continue-button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 11px;
        border: 1px solid #3b6747;
        border-radius: 4px;
        color: #8de4aa;
        text-decoration: none;
        font-size: 10px;
        font-weight: 650;
        transition: .2s;
    }

    .continue-button:hover {
        background: #1b3925;
        border-color: #6ecb89;
        color: #b0f0c0;
    }

    /* OVERALL PROGRESS */

    .overall-content {
        padding: 23px;
    }

    .overall-progress {
        display: flex;
        align-items: center;
        gap: 19px;
        margin-bottom: 22px;
    }

    .progress-circle {
        --progress: 0%;
        width: 105px;
        height: 105px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: conic-gradient(
            #65d68a var(--progress),
            #28382d var(--progress)
        );
        position: relative;
    }

    .progress-circle::before {
        content: '';
        position: absolute;
        inset: 8px;
        border-radius: 50%;
        background: #121b16;
    }

    .progress-circle-value {
        position: relative;
        z-index: 1;
        color: #e9f5ec;
        font-size: 21px;
        font-weight: 750;
    }

    .overall-text h4 {
        color: #eaf1eb;
        font-size: 13px;
        margin: 0 0 7px;
    }

    .overall-text p {
        color: #849188;
        font-size: 10px;
        line-height: 1.7;
        margin: 0;
    }

    .overall-divider {
        border-top: 1px solid #293a2e;
        margin: 18px 0;
    }

    .overall-stat {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 13px;
    }

    .overall-stat:last-child {
        margin-bottom: 0;
    }

    .overall-stat span {
        color: #89968d;
        font-size: 10px;
    }

    .overall-stat strong {
        color: #e5eee7;
        font-size: 11px;
    }

    /* EMPTY STATE */

    .empty-learning {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-learning-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 50%;
        background: #1b3925;
        color: #8de4aa;
        font-size: 25px;
    }

    .empty-learning h4 {
        color: #e9f1eb;
        font-size: 14px;
        margin: 0 0 8px;
    }

    .empty-learning p {
        max-width: 340px;
        margin: 0 auto 18px;
        color: #849188;
        font-size: 11px;
        line-height: 1.8;
    }

    .empty-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        background: #75d994;
        color: #102117;
        text-decoration: none;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 750;
        transition: .2s;
    }

    .empty-button:hover {
        background: #a0edb5;
        color: #102117;
        transform: translateY(-2px);
    }

    /* ACTIVITY */

    .activity-list {
        padding: 7px 21px;
    }

    .activity-item {
        display: flex;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #26362b;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-marker {
        width: 29px;
        height: 29px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #1b3925;
        color: #8de4aa;
        font-size: 12px;
    }

    .activity-text {
        color: #b9c5bc;
        font-size: 10px;
        line-height: 1.6;
    }

    .activity-text strong {
        color: #e6eee8;
    }

    .activity-time {
        color: #718078;
        font-size: 9px;
        margin-top: 4px;
    }

    .activity-empty {
        padding: 25px 15px;
        color: #829087;
        font-size: 10px;
        text-align: center;
    }

    /* ANIMATION */

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(12px);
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

    @media(max-width: 950px) {
        .overview-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .learning-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 650px) {
        .student-dashboard {
            padding: 25px 15px 45px;
        }

        .dashboard-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .dashboard-heading h1 {
            font-size: 24px;
        }

        .learning-hero {
            padding: 25px 21px;
        }

        .hero-content h2 {
            font-size: 20px;
        }

        .hero-decoration {
            display: none;
        }

        .overview-grid {
            gap: 10px;
        }

        .overview-card {
            padding: 15px;
        }

        .overview-value {
            font-size: 23px;
        }

        .progress-course {
            flex-wrap: wrap;
        }

        .progress-thumbnail {
            width: 95px;
            height: 75px;
        }

        .progress-course-action {
            width: 100%;
            justify-content: flex-end;
        }

        .overall-progress {
            flex-direction: column;
            text-align: center;
        }

        .panel-heading {
            padding: 17px;
        }
    }
</style>
@endsection


@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA DASHBOARD PESERTA
    |--------------------------------------------------------------------------
    | $enrollments akan diisi dari database setelah fitur enrollment
    | dan progress pembelajaran selesai dibuat.
    */

    $myEnrollments = $enrollments ?? collect();

    $totalEnrolled = $myEnrollments->count();

    $completedCourses = $myEnrollments->filter(function ($item) {
        return (float) data_get($item, 'progress_percentage', 0) >= 100;
    })->count();

    $activeCourses = $myEnrollments->filter(function ($item) {
        $progress = (float) data_get($item, 'progress_percentage', 0);
        return $progress > 0 && $progress < 100;
    })->count();

    $totalProgress = $myEnrollments->sum(function ($item) {
        return min(100, max(0, (float) data_get($item, 'progress_percentage', 0)));
    });

    $averageProgress = $totalEnrolled > 0
        ? round($totalProgress / $totalEnrolled)
        : 0;

    $continueCourses = $myEnrollments->filter(function ($item) {
        $progress = (float) data_get($item, 'progress_percentage', 0);
        return $progress < 100;
    })->sortByDesc('updated_at');

    $latestActivities = $recentActivities ?? collect();
@endphp


<div class="student-dashboard">
<div class="student-container">

    {{-- HEADER --}}

    <div class="dashboard-heading">
        <div>
            <div class="breadcrumb">
                CourseHub <span>/</span>
                <strong>Dashboard</strong>
            </div>

            <h1>Dashboard Belajar</h1>

            <p>
                Selamat datang kembali, {{ auth()->user()->name }}.
                Yuk, lanjutkan perjalanan belajarmu!
            </p>
        </div>

        <div class="date-label">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>


    {{-- HERO --}}

    <div class="learning-hero">

        <div class="hero-content">
            <div class="hero-label">Your Learning Space</div>

            <h2>
                Setiap langkah kecil membawa kamu lebih dekat pada tujuan.
            </h2>

            <p>
                Terus kembangkan kemampuanmu melalui materi pembelajaran
                yang tersedia di CourseHub. Belajar dengan ritmemu sendiri
                dan pantau setiap perkembanganmu di sini.
            </p>

            <a href="{{ route('catalog.index') }}" class="hero-button">
                Jelajahi Course <span>→</span>
            </a>
        </div>

        <div class="hero-decoration">
            <div class="hero-decoration-inner">
                ▤
            </div>
        </div>

    </div>


    {{-- LEARNING OVERVIEW --}}

    <div class="overview-grid">

        <div class="overview-card">
            <div class="overview-top">
                <span class="overview-label">Course Diikuti</span>
                <div class="overview-icon green">▤</div>
            </div>

            <div class="overview-value">{{ $totalEnrolled }}</div>
            <div class="overview-caption">Total pembelajaranmu</div>
        </div>


        <div class="overview-card">
            <div class="overview-top">
                <span class="overview-label">Sedang Dipelajari</span>
                <div class="overview-icon blue">◷</div>
            </div>

            <div class="overview-value">{{ $activeCourses }}</div>
            <div class="overview-caption">Course belum selesai</div>
        </div>


        <div class="overview-card">
            <div class="overview-top">
                <span class="overview-label">Course Selesai</span>
                <div class="overview-icon gold">✓</div>
            </div>

            <div class="overview-value">{{ $completedCourses }}</div>
            <div class="overview-caption">Pembelajaran dituntaskan</div>
        </div>


        <div class="overview-card">
            <div class="overview-top">
                <span class="overview-label">Rata-rata Progress</span>
                <div class="overview-icon purple">↗</div>
            </div>

            <div class="overview-value">{{ $averageProgress }}%</div>
            <div class="overview-caption">Perkembangan belajarmu</div>
        </div>

    </div>


    {{-- MAIN CONTENT --}}

    <div class="learning-layout">

        <div class="learning-main">

            {{-- CONTINUE LEARNING --}}

            <div class="content-panel">

                <div class="panel-heading">
                    <div>
                        <h3>Lanjutkan Belajar</h3>
                        <p>Course yang belum kamu selesaikan.</p>
                    </div>

                    <a href="{{ route('catalog.index') }}" class="panel-link">
                        Jelajahi Course →
                    </a>
                </div>


                @if($continueCourses->count())

                    <div class="course-progress-list">

                        @foreach($continueCourses as $enrollment)

                            @php
                                $course = data_get($enrollment, 'course');
                                $progress = min(100, max(0, (float) data_get($enrollment, 'progress_percentage', 0)));
                            @endphp

                            @if($course)

                                <div class="progress-course">

                                    <div class="progress-thumbnail">
                                        @if($course->thumbnail)
                                            <img
                                                src="{{ asset('storage/' . $course->thumbnail) }}"
                                                alt="{{ $course->title }}">
                                        @else
                                            <div class="thumbnail-placeholder">
                                                ▤
                                            </div>
                                        @endif
                                    </div>


                                    <div class="progress-detail">

                                        <div class="progress-course-category">
                                            {{ data_get($course, 'category.name', 'PEMBELAJARAN') }}
                                        </div>

                                        <h4 class="progress-course-title">
                                            {{ $course->title }}
                                        </h4>

                                        <div class="progress-course-instructor">
                                            Oleh {{ $course->instructor }}
                                        </div>

                                        <div class="progress-meta">
                                            <span>Progress pembelajaran</span>

                                            <span class="progress-percentage">
                                                {{ $progress }}%
                                            </span>
                                        </div>

                                        <div class="progress-track">
                                            <div
                                                class="progress-fill"
                                                style="width: {{ $progress }}%;">
                                            </div>
                                        </div>

                                    </div>


                                    <div class="progress-course-action">
                                        <a
                                            href="{{ route('courses.show', $course->id) }}"
                                            class="continue-button">
                                            Buka Course →
                                        </a>
                                    </div>

                                </div>

                            @endif

                        @endforeach

                    </div>

                @else

                    <div class="empty-learning">

                        <div class="empty-learning-icon">
                            ▤
                        </div>

                        <h4>Belum Ada Pembelajaran</h4>

                        <p>
                            Kamu belum mengikuti course apa pun.
                            Mulai perjalanan belajarmu dengan memilih
                            course yang sesuai dengan minat dan tujuanmu.
                        </p>

                        <a href="{{ route('catalog.index') }}" class="empty-button">
                            Temukan Course
                        </a>

                    </div>

                @endif

            </div>


            {{-- ALL MY COURSES --}}

            <div class="content-panel">

                <div class="panel-heading">
                    <div>
                        <h3>My Learning</h3>
                        <p>Semua course yang telah kamu ikuti.</p>
                    </div>

                    <span class="panel-link">
                        {{ $totalEnrolled }} Course
                    </span>
                </div>


                @if($myEnrollments->count())

                    <div class="course-progress-list">

                        @foreach($myEnrollments as $enrollment)

                            @php
                                $course = data_get($enrollment, 'course');
                                $progress = min(100, max(0, (float) data_get($enrollment, 'progress_percentage', 0)));
                            @endphp

                            @if($course)

                                <div class="progress-course">

                                    <div class="progress-thumbnail">
                                        @if($course->thumbnail)
                                            <img
                                                src="{{ asset('storage/' . $course->thumbnail) }}"
                                                alt="{{ $course->title }}">
                                        @else
                                            <div class="thumbnail-placeholder">
                                                ▤
                                            </div>
                                        @endif
                                    </div>


                                    <div class="progress-detail">

                                        <div class="progress-course-category">
                                            {{ data_get($course, 'category.name', 'PEMBELAJARAN') }}
                                        </div>

                                        <h4 class="progress-course-title">
                                            {{ $course->title }}
                                        </h4>

                                        <div class="progress-course-instructor">
                                            Oleh {{ $course->instructor }}
                                        </div>

                                        <div class="progress-meta">
                                            <span>
                                                @if($progress >= 100)
                                                    Course selesai
                                                @else
                                                    Sedang berlangsung
                                                @endif
                                            </span>

                                            <span class="progress-percentage">
                                                {{ $progress }}%
                                            </span>
                                        </div>

                                        <div class="progress-track">
                                            <div
                                                class="progress-fill"
                                                style="width: {{ $progress }}%;">
                                            </div>
                                        </div>

                                    </div>


                                    <div class="progress-course-action">
                                        <a
                                            href="{{ route('courses.show', $course->id) }}"
                                            class="continue-button">
                                            Lihat →
                                        </a>
                                    </div>

                                </div>

                            @endif

                        @endforeach

                    </div>

                @else

                    <div class="activity-empty">
                        Course yang kamu ikuti akan ditampilkan di sini.
                    </div>

                @endif

            </div>

        </div>


        {{-- RIGHT SIDEBAR --}}

        <div class="learning-sidebar">

            {{-- OVERALL PROGRESS --}}

            <div class="content-panel">

                <div class="panel-heading">
                    <div>
                        <h3>Learning Progress</h3>
                        <p>Ringkasan perkembangan belajarmu.</p>
                    </div>
                </div>


                <div class="overall-content">

                    <div class="overall-progress">

                        <div
                            class="progress-circle"
                            style="--progress: {{ $averageProgress }}%;">

                            <span class="progress-circle-value">
                                {{ $averageProgress }}%
                            </span>

                        </div>

                        <div class="overall-text">
                            <h4>
                                @if($averageProgress >= 100 && $totalEnrolled > 0)
                                    Luar Biasa!
                                @elseif($averageProgress > 0)
                                    Terus Berkembang!
                                @else
                                    Mulai Belajar!
                                @endif
                            </h4>

                            <p>
                                @if($totalEnrolled > 0)
                                    Ini adalah rata-rata perkembangan
                                    dari seluruh course yang kamu ikuti.
                                @else
                                    Progress belajarmu akan muncul
                                    setelah mengikuti course.
                                @endif
                            </p>
                        </div>

                    </div>


                    <div class="overall-divider"></div>


                    <div class="overall-stat">
                        <span>Total Course</span>
                        <strong>{{ $totalEnrolled }}</strong>
                    </div>

                    <div class="overall-stat">
                        <span>Sedang Berlangsung</span>
                        <strong>{{ $activeCourses }}</strong>
                    </div>

                    <div class="overall-stat">
                        <span>Telah Diselesaikan</span>
                        <strong>{{ $completedCourses }}</strong>
                    </div>

                </div>

            </div>


            {{-- RECENT ACTIVITY --}}

            <div class="content-panel">

                <div class="panel-heading">
                    <div>
                        <h3>Aktivitas Terbaru</h3>
                        <p>Riwayat aktivitas pembelajaran.</p>
                    </div>
                </div>


                @if($latestActivities->count())

                    <div class="activity-list">

                        @foreach($latestActivities as $activity)

                            <div class="activity-item">

                                <div class="activity-marker">
                                    ✓
                                </div>

                                <div>
                                    <div class="activity-text">
                                        {!! e(data_get($activity, 'description', 'Aktivitas pembelajaran')) !!}
                                    </div>

                                    <div class="activity-time">
                                        {{ data_get($activity, 'created_at')
                                            ? \Carbon\Carbon::parse(data_get($activity, 'created_at'))->diffForHumans()
                                            : '' }}
                                    </div>
                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="activity-empty">
                        Aktivitas belajarmu akan muncul di sini.
                    </div>

                @endif

            </div>

        </div>

    </div>

</div>
</div>

@endsection