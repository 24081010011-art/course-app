@extends('layouts.app')

@section('title', $course->title)

@section('styles')
<style>
    body {
        background: #0b110e !important;
        color: #e5eae6;
    }

    .detail-page,
    .detail-page * {
        box-sizing: border-box;
    }

    .detail-page {
        min-height: calc(100vh - 60px);
        padding: 35px 5% 70px;
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 80% 0%, rgba(24, 100, 59, .13), transparent 35%),
            #0b110e;
    }

    .detail-container {
        max-width: 1200px;
        margin: auto;
        position: relative;
        z-index: 1;
    }

    /* BACKGROUND ANIMATION */

    .detail-page::before,
    .detail-page::after {
        content: "";
        position: fixed;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        filter: blur(100px);
        opacity: .10;
        pointer-events: none;
        z-index: 0;
        animation: ambientFloat 12s ease-in-out infinite alternate;
    }

    .detail-page::before {
        background: #20a75b;
        top: 10%;
        right: -180px;
    }

    .detail-page::after {
        background: #176c3c;
        bottom: 0;
        left: -180px;
        animation-delay: -5s;
    }

    @keyframes ambientFloat {
        from {
            transform: translateY(-20px);
        }
        to {
            transform: translateY(35px);
        }
    }

    /* ENTRANCE ANIMATION */

    @keyframes revealUp {
        from {
            opacity: 0;
            transform: translateY(22px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-in {
        opacity: 0;
        animation: revealUp .65s ease forwards;
    }

    .delay-1 { animation-delay: .08s; }
    .delay-2 { animation-delay: .16s; }
    .delay-3 { animation-delay: .24s; }
    .delay-4 { animation-delay: .32s; }
    .delay-5 { animation-delay: .40s; }

    /* BREADCRUMB */

    .breadcrumb {
        font-size: 12px;
        color: #829087;
        margin-bottom: 25px;
        animation: revealUp .5s ease both;
    }

    .breadcrumb a {
        color: #69cf91;
        text-decoration: none;
        transition: .2s;
    }

    .breadcrumb a:hover {
        color: #a0f0b8;
    }

    .breadcrumb span {
        margin: 0 9px;
        color: #46544b;
    }

    /* HEADER */

    .detail-header {
        margin-bottom: 27px;
    }

    .category-label {
        display: inline-block;
        color: #79d99b;
        background: #173322;
        border: 1px solid #315b3e;
        padding: 7px 11px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
        margin-bottom: 13px;
        transition: .25s;
    }

    .category-label:hover {
        background: #20452e;
        border-color: #54a96e;
        transform: translateY(-2px);
    }

    .detail-header h1 {
        color: #f1f5f2 !important;
        font-size: 31px;
        font-weight: 750;
        letter-spacing: -.8px;
        line-height: 1.35;
        margin: 0 0 12px;
    }

    .detail-header p {
        color: #89968d !important;
        font-size: 13px;
        line-height: 1.9;
        max-width: 750px;
        margin: 0;
    }

    .course-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
        margin-top: 18px;
    }

    .meta-item {
        color: #a9b7ad;
        font-size: 11px;
    }

    .meta-item strong {
        color: #e0e9e2;
        font-weight: 600;
    }

    /* MAIN LAYOUT */

    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 25px;
        align-items: start;
    }

    .main-content {
        min-width: 0;
    }

    .preview-card,
    .content-card,
    .sidebar-card {
        background: rgba(18, 27, 22, .96);
        border: 1px solid #26372c;
        border-radius: 8px;
        overflow: hidden;
        transition: border-color .3s, box-shadow .3s, transform .3s;
    }

    .preview-card:hover,
    .content-card:hover,
    .sidebar-card:hover {
        border-color: #3b6247;
        box-shadow: 0 12px 35px rgba(0, 0, 0, .16);
    }

    /* VIDEO PREVIEW */

    .preview-wrapper {
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #0e1712;
        position: relative;
        overflow: hidden;
    }

    .preview-wrapper iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    .preview-thumbnail {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .6s ease;
    }

    .preview-card:hover .preview-thumbnail {
        transform: scale(1.035);
    }

    .preview-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #8de4aa;
        background: linear-gradient(135deg, #14251a, #203b29);
    }

    .preview-placeholder span {
        font-size: 45px;
        margin-bottom: 10px;
    }

    .preview-placeholder small {
        color: #a0b5a5;
        font-size: 12px;
    }

    .preview-caption {
        padding: 13px 17px;
        color: #89968d;
        font-size: 11px;
        border-top: 1px solid #26372c;
    }

    /* CONTENT CARD */

    .content-card {
        margin-top: 20px;
        padding: 25px;
    }

    .section-title {
        color: #edf3ee !important;
        font-size: 16px;
        font-weight: 650;
        margin: 0 0 17px;
        padding-bottom: 13px;
        border-bottom: 1px solid #28372d;
    }

    .description-text {
        color: #a8b5ac;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
    }

    /* INSTRUCTOR */

    .instructor-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px;
        background: #17231b;
        border: 1px solid #2c4032;
        border-radius: 6px;
        transition: .25s;
    }

    .instructor-card:hover {
        background: #1c2d21;
        border-color: #416c4d;
        transform: translateY(-3px);
    }

    .instructor-avatar {
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #1d3927, #28613c);
        border: 1px solid #467a54;
        color: #a2edb8;
        font-size: 17px;
        font-weight: 700;
    }

    .instructor-info small {
        display: block;
        color: #829087;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .instructor-info strong {
        display: block;
        color: #e5eee7;
        font-size: 13px;
        font-weight: 650;
    }

    /* SIDEBAR */

    .sidebar-card {
        padding: 21px;
        margin-bottom: 17px;
    }

    .sidebar-thumbnail {
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #1a2920;
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 19px;
    }

    .sidebar-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .sidebar-card:hover .sidebar-thumbnail img {
        transform: scale(1.05);
    }

    .sidebar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #80c997;
        font-size: 35px;
        background: linear-gradient(135deg, #14251a, #203b29);
    }

    .price-label {
        color: #829087;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .course-price {
        color: #8de4aa;
        font-size: 27px;
        font-weight: 750;
        margin-bottom: 19px;
        background: linear-gradient(100deg, #8de4aa, #40bd70);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* INFORMATION */

    .information-list {
        border-top: 1px solid #28372d;
        padding-top: 15px;
    }

    .information-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #243129;
        font-size: 11px;
        transition: padding .2s;
    }

    .information-row:hover {
        padding-left: 5px;
    }

    .information-row:last-child {
        border-bottom: none;
    }

    .information-row span:first-child {
        color: #829087;
    }

    .information-row span:last-child {
        color: #d5e0d8;
        text-align: right;
        font-weight: 600;
    }

    /* STUDENT COUNT */

    .student-count {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px;
        margin: 16px 0 5px;
        background: linear-gradient(110deg, rgba(35, 95, 54, .25), rgba(25, 55, 35, .35));
        border: 1px solid #31583b;
        border-radius: 6px;
        transition: .25s;
    }

    .student-count:hover {
        border-color: #5ca875;
        background: linear-gradient(110deg, rgba(35, 110, 58, .32), rgba(25, 65, 38, .42));
        transform: translateY(-2px);
    }

    .student-count-icon {
        width: 37px;
        height: 37px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 6px;
        background: #20472d;
        color: #8de4aa;
    }

    .student-count-icon svg {
        width: 19px;
        height: 19px;
    }

    .student-count-info small {
        display: block;
        color: #8b9b8f;
        font-size: 10px;
        margin-bottom: 3px;
    }

    .student-count-info strong {
        display: block;
        color: #a0edb7;
        font-size: 17px;
        font-weight: 750;
    }

    /* STATUS */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 4px;
        font-size: 10px;
    }

    .status-published {
        background: #173322;
        border: 1px solid #315b3e;
        color: #8de4aa;
    }

    .status-published::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #65d88b;
        box-shadow: 0 0 8px rgba(101, 216, 139, .6);
        animation: pulseDot 1.8s infinite;
    }

    .status-draft {
        background: #30291b;
        border: 1px solid #59482b;
        color: #ddc184;
    }

    @keyframes pulseDot {
        50% { opacity: .4; }
    }

    /* BUTTONS */

    .btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 43px;
        padding: 11px 15px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: transform .22s, box-shadow .22s, background .22s;
    }

    .btn:hover:not(:disabled) {
        transform: translateY(-3px);
    }

    .btn-primary {
        color: #07150c;
        background: linear-gradient(110deg, #36b96a, #75df99);
        border: 1px solid #4cce7d;
        box-shadow: 0 5px 16px rgba(54, 185, 106, .12);
    }

    .btn-primary:hover {
        color: #07150c;
        background: linear-gradient(110deg, #29a85b, #5bce82);
        box-shadow: 0 8px 22px rgba(54, 185, 106, .2);
    }

    .btn-secondary {
        color: #c0cbc3;
        background: #1a251e;
        border: 1px solid #35453a;
    }

    .btn-secondary:hover {
        color: white;
        background: #26352b;
        border-color: #54705b;
    }

    .btn-danger {
        color: #f49b9b;
        background: #351d20;
        border: 1px solid #593034;
    }

    .btn-danger:hover {
        color: white;
        background: #51282d;
    }

    .btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .button-group {
        display: grid;
        gap: 9px;
        margin-top: 19px;
    }

    /* ADMIN NOTICE */

    .admin-notice {
        padding: 13px;
        background: #17271d;
        border-left: 2px solid #43bd73;
        color: #a5b7aa;
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 17px;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .detail-layout {
            grid-template-columns: 1fr;
        }

        .sidebar-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            align-items: start;
        }
    }

    @media (max-width: 600px) {
        .detail-page {
            padding: 25px 16px 45px;
        }

        .detail-header h1 {
            font-size: 23px;
        }

        .sidebar-column {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .content-card {
            padding: 19px;
        }

        .course-meta {
            gap: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }

        .animate-in {
            opacity: 1;
        }
    }
</style>
@endsection


@section('content')

@php
    $studentCount = $course->enrollments()
        ->where('status', 'active')
        ->count();
@endphp

<div class="detail-page">
    <div class="detail-container">

        {{-- BREADCRUMB --}}
        <div class="breadcrumb">
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('courses.index') }}">Kelola Course</a>
            @else
                <a href="{{ route('catalog.index') }}">Katalog Course</a>
            @endif

            <span>/</span>
            Detail Course
        </div>


        {{-- COURSE HEADER --}}
        <div class="detail-header animate-in delay-1">

            <div class="category-label">
                {{ $course->category->name ?? 'Uncategorized' }}
            </div>

            <h1>{{ $course->title }}</h1>

            <p>{{ $course->description }}</p>

            <div class="course-meta">

                <div class="meta-item">
                    Instruktur:
                    <strong>{{ $course->instructor }}</strong>
                </div>

                <div class="meta-item">
                    Level:
                    <strong>{{ $course->level ?? 'Pemula' }}</strong>
                </div>

                <div class="meta-item">
                    Durasi:
                    <strong>{{ $course->duration ?? 'Fleksibel' }}</strong>
                </div>

            </div>
        </div>


        {{-- MAIN LAYOUT --}}
        <div class="detail-layout">

            {{-- LEFT CONTENT --}}
            <div class="main-content">

                {{-- VIDEO PREVIEW --}}
                <div class="preview-card animate-in delay-2">

                    <div class="preview-wrapper">

                        @if($course->preview_video_url)

                            @php
                                $videoUrl = $course->preview_video_url;
                                $videoId = null;

                                if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/', $videoUrl, $matches)) {
                                    $videoId = $matches[1];
                                }
                            @endphp

                            @if($videoId)

                                <iframe
                                    src="https://www.youtube-nocookie.com/embed/{{ $videoId }}"
                                    title="Course Preview"
                                    allowfullscreen
                                    loading="lazy">
                                </iframe>

                            @elseif($course->thumbnail)

                                <img
                                    src="{{ asset('storage/' . $course->thumbnail) }}"
                                    class="preview-thumbnail"
                                    alt="{{ $course->title }}"
                                >

                            @else

                                <div class="preview-placeholder">
                                    <span>▧</span>
                                    <small>Course Preview</small>
                                </div>

                            @endif

                        @elseif($course->thumbnail)

                            <img
                                src="{{ asset('storage/' . $course->thumbnail) }}"
                                class="preview-thumbnail"
                                alt="{{ $course->title }}"
                            >

                        @else

                            <div class="preview-placeholder">
                                <span>▧</span>
                                <small>Course Preview</small>
                            </div>

                        @endif

                    </div>

                    <div class="preview-caption">
                        Course Preview
                    </div>

                </div>


                {{-- DESCRIPTION --}}
                <div class="content-card animate-in delay-3">

                    <h2 class="section-title">
                        Tentang Course Ini
                    </h2>

                    <div class="description-text">
                        {{ $course->description }}
                    </div>

                </div>


                {{-- INSTRUCTOR --}}
                <div class="content-card animate-in delay-4">

                    <h2 class="section-title">
                        Instruktur
                    </h2>

                    <div class="instructor-card">

                        <div class="instructor-avatar">
                            {{ strtoupper(substr($course->instructor ?? 'I', 0, 1)) }}
                        </div>

                        <div class="instructor-info">

                            <small>Course Instructor</small>

                            <strong>
                                {{ $course->instructor }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>


            {{-- RIGHT SIDEBAR --}}
            <div class="sidebar-column">

                <div class="sidebar-card animate-in delay-3">

                    {{-- THUMBNAIL --}}
                    <div class="sidebar-thumbnail">

                        @if($course->thumbnail)

                            <img
                                src="{{ asset('storage/' . $course->thumbnail) }}"
                                alt="{{ $course->title }}"
                            >

                        @else

                            <div class="sidebar-placeholder">
                                ▧
                            </div>

                        @endif

                    </div>


                    {{-- PRICE --}}
                    <div class="price-label">
                        Harga Course
                    </div>

                    <div class="course-price">

                        @if($course->price == 0)
                            Gratis
                        @else
                            Rp{{ number_format($course->price, 0, ',', '.') }}
                        @endif

                    </div>


                    {{-- COURSE INFORMATION --}}
                    <div class="information-list">

                        <div class="information-row">
                            <span>Kategori</span>
                            <span>
                                {{ $course->category->name ?? '-' }}
                            </span>
                        </div>

                        <div class="information-row">
                            <span>Tingkat</span>
                            <span>
                                {{ $course->level ?? 'Pemula' }}
                            </span>
                        </div>

                        <div class="information-row">
                            <span>Durasi</span>
                            <span>
                                {{ $course->duration ?? 'Fleksibel' }}
                            </span>
                        </div>

                        <div class="information-row">
                            <span>Status</span>
                            <span>
                                @if($course->is_published)
                                    <span class="status-badge status-published">
                                        Published
                                    </span>
                                @else
                                    <span class="status-badge status-draft">
                                        Draft
                                    </span>
                                @endif
                            </span>
                        </div>

                    </div>


                    {{-- STUDENT COUNT --}}
                    <div class="student-count">

                        <div class="student-count-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="10" cy="7" r="4"/>
                                <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>

                        <div class="student-count-info">
                            <small>Peserta Terdaftar</small>
                            <strong>
                                {{ number_format($studentCount, 0, ',', '.') }}
                                <span style="font-size: 11px; font-weight: 500;">murid</span>
                            </strong>
                        </div>

                    </div>



                {{-- ACTIONS --}}
                @if(auth()->user()->role === 'admin')

                    <div class="button-group">

                        <a
                            href="{{ route('courses.edit', $course->id) }}"
                            class="btn btn-primary">
                            Edit Course
                        </a>

                        <a
                            href="{{ route('courses.index') }}"
                            class="btn btn-secondary">
                            Kembali ke Management
                        </a>

                    </div>

                @else

                    @if($enrollment && $enrollment->status === 'active')

                        <div class="admin-notice">
                            Kamu sudah terdaftar di course ini.
                            Selamat belajar dan tingkatkan kemampuanmu!
                        </div>

                        <a
                            href="{{ route('student.my-courses') }}"
                            class="btn btn-primary">
                            Course Saya →
                        </a>

                    @elseif($enrollment && $enrollment->status === 'pending')

                        <div class="admin-notice">
                            Pendaftaran kamu sudah tercatat.
                            Silakan selesaikan pembayaran untuk mendapatkan akses
                            ke seluruh materi course.
                        </div>

                        @if($course->price > 0)

                            <div class="button-group">

                                <a
                                    href="{{ route('payment.checkout', $course->id) }}"
                                    class="btn btn-primary">
                                    Lanjutkan Pembayaran →
                                </a>

                                <a
                                    href="{{ route('catalog.index') }}"
                                    class="btn btn-secondary">
                                    Kembali ke Katalog
                                </a>

                            </div>

                        @else

                            <button
                                type="button"
                                class="btn btn-secondary"
                                disabled>
                                Pendaftaran Diproses
                            </button>

                        @endif

                    @else

                        <form
                            action="{{ route('courses.enroll', $course->id) }}"
                            method="POST"
                            class="button-group">

                            @csrf

                            <button type="submit" class="btn btn-primary">

                                @if($course->price == 0)
                                    Daftar Course Gratis →
                                @else
                                    Daftar Course →
                                @endif

                            </button>

                        </form>

                    @endif

                @endif


                {{-- ADMIN INFORMATION --}}
                @if(auth()->user()->role === 'admin')

                    <div class="sidebar-card animate-in delay-4">

                        <h3 class="section-title">
                            Course Management
                        </h3>

                        <div class="admin-notice">
                            Kamu sedang melihat halaman detail course
                            sebagai administrator. Pastikan informasi,
                            harga, dan status publikasi sudah sesuai.
                        </div>

                        <div class="information-list" style="margin-bottom: 17px;">

                            <div class="information-row">
                                <span>Dibuat</span>
                                <span>
                                    {{ $course->created_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>

                            <div class="information-row">
                                <span>Diperbarui</span>
                                <span>
                                    {{ $course->updated_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>

                        </div>

                        <form
                            action="{{ route('courses.destroy', $course->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus course ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus Course
                            </button>

                        </form>

                    </div>

                @endif

            </div>

        </div>

    </div>
</div>

@endsection