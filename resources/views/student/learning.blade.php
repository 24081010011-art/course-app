?variant="standard" id="83621" title="Learning Room Blade Template"}
@extends('layouts.app')

@section('title', $lesson->title . ' - Learning Room')

@section('styles')
<style>
    .learning-page {
        max-width: 1440px;
        margin: 0 auto;
        padding: 30px 24px 60px;
        color: #e8f0eb;
    }

    .learning-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .back-link {
        color: #9baaa1;
        text-decoration: none;
        font-size: 13px;
        transition: .2s;
    }

    .back-link:hover {
        color: #6ee7a8;
    }

    .course-heading {
        margin-top: 12px;
    }

    .course-heading h1 {
        font-size: 25px;
        margin: 0 0 7px;
        font-weight: 700;
        letter-spacing: -.5px;
    }

    .course-heading p {
        color: #8d9c93;
        font-size: 13px;
        margin: 0;
    }

    .learning-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 24px;
        align-items: start;
    }

    .main-panel {
        min-width: 0;
    }

    .video-container {
        background: #101a15;
        border: 1px solid #25362c;
        border-radius: 18px;
        overflow: hidden;
    }

    .video-player {
        width: 100%;
        aspect-ratio: 16 / 9;
        background:
            radial-gradient(circle at center, #1b3527 0%, #101a15 65%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .video-player iframe,
    .video-player video {
        width: 100%;
        height: 100%;
        border: 0;
    }

    .video-placeholder {
        text-align: center;
        padding: 30px;
        color: #a5b5aa;
    }

    .video-placeholder .play-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: rgba(74, 222, 128, .12);
        border: 1px solid rgba(74, 222, 128, .3);
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 15px;
        color: #6ee7a8;
        font-size: 24px;
    }

    .video-placeholder h3 {
        color: #e8f0eb;
        font-size: 17px;
        margin-bottom: 7px;
    }

    .video-placeholder p {
        font-size: 12px;
        margin: 0;
    }

    .video-caption {
        padding: 17px 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-top: 1px solid #25362c;
    }

    .video-caption strong {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .video-caption span {
        color: #8d9c93;
        font-size: 12px;
    }

    .lesson-number {
        color: #6ee7a8 !important;
        font-weight: 600;
        white-space: nowrap;
    }

    .lesson-info {
        background: #17231c;
        border: 1px solid #263a2d;
        border-radius: 16px;
        padding: 25px;
        margin-top: 20px;
    }

    .section-label {
        color: #6ee7a8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .lesson-info h2 {
        font-size: 21px;
        margin: 0 0 12px;
    }

    .lesson-description {
        color: #a4b2a8;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 20px;
        white-space: pre-line;
    }

    .lesson-content {
        color: #c4d0c8;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
        border-top: 1px solid #2a3b30;
        padding-top: 18px;
        margin-bottom: 20px;
    }

    .lesson-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-top: 1px solid #2a3b30;
        padding-top: 20px;
    }

    .btn-learning {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary-learning {
        color: #092016;
        background: linear-gradient(135deg, #6ee7a8, #34d399);
    }

    .btn-primary-learning:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(52, 211, 153, .18);
    }

    .btn-completed {
        background: #203c2b;
        color: #6ee7a8;
        border: 1px solid #326346;
        cursor: default;
    }

    .btn-secondary-learning {
        background: #202d25;
        color: #c2cec6;
        border: 1px solid #34463a;
    }

    .btn-secondary-learning:hover {
        background: #293a30;
    }

    .learning-sidebar {
        background: #17231c;
        border: 1px solid #293b30;
        border-radius: 17px;
        overflow: hidden;
        position: sticky;
        top: 25px;
    }

    .sidebar-header {
        padding: 22px;
        border-bottom: 1px solid #293b30;
    }

    .sidebar-header h3 {
        font-size: 16px;
        margin: 0 0 7px;
    }

    .sidebar-header p {
        color: #8d9c93;
        font-size: 11px;
        margin: 0;
    }

    .course-progress {
        padding: 18px 22px;
        border-bottom: 1px solid #293b30;
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 11px;
    }

    .progress-info span:first-child {
        color: #a5b5aa;
    }

    .progress-info strong {
        color: #6ee7a8;
    }

    .progress-track {
        width: 100%;
        height: 7px;
        background: #293a30;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #34d399, #86efac);
        border-radius: 20px;
        transition: width .5s ease;
    }

    .lesson-list {
        padding: 10px;
        max-height: 550px;
        overflow-y: auto;
    }

    .lesson-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 12px;
        border-radius: 10px;
        text-decoration: none;
        color: #c0ccc3;
        transition: .2s;
        margin-bottom: 4px;
    }

    .lesson-item:hover {
        background: #223329;
    }

    .lesson-item.active {
        background: rgba(52, 211, 153, .10);
        border: 1px solid rgba(52, 211, 153, .2);
        color: #ffffff;
    }

    .lesson-status {
        width: 25px;
        height: 25px;
        flex-shrink: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        background: #293a30;
        color: #a7b6ac;
        margin-top: 1px;
    }

    .lesson-status.done {
        background: #1d5035;
        color: #6ee7a8;
    }

    .lesson-item.active .lesson-status {
        background: #34d399;
        color: #092016;
    }

    .lesson-item-info {
        flex: 1;
        min-width: 0;
    }

    .lesson-item-info strong {
        display: block;
        font-size: 11px;
        line-height: 1.5;
        margin-bottom: 4px;
    }

    .lesson-item-info span {
        color: #84958a;
        font-size: 10px;
    }

    .sidebar-footer {
        padding: 16px 20px;
        border-top: 1px solid #293b30;
    }

    .sidebar-footer a {
        color: #6ee7a8;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
    }

    .learning-alert {
        padding: 13px 16px;
        background: rgba(52, 211, 153, .10);
        border: 1px solid rgba(52, 211, 153, .25);
        border-radius: 10px;
        color: #83e9b3;
        font-size: 12px;
        margin-bottom: 18px;
    }

    @media (max-width: 950px) {
        .learning-layout {
            grid-template-columns: 1fr;
        }

        .learning-sidebar {
            position: static;
        }

        .lesson-list {
            max-height: 400px;
        }
    }

    @media (max-width: 600px) {
        .learning-page {
            padding: 20px 14px 40px;
        }

        .learning-top {
            align-items: flex-start;
        }

        .course-heading h1 {
            font-size: 21px;
        }

        .lesson-info {
            padding: 19px;
        }

        .lesson-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .lesson-actions form,
        .lesson-actions .btn-learning {
            width: 100%;
        }

        .video-caption {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')

@php
    $completedCount = $progress->where('is_completed', true)->count();
    $totalLessons = $lessons->count();

    $courseProgress = $totalLessons > 0
        ? round(($completedCount / $totalLessons) * 100)
        : 0;

    $currentIndex = $lessons->search(function ($item) use ($lesson) {
        return $item->id === $lesson->id;
    });

    $previousLesson = $currentIndex > 0
        ? $lessons[$currentIndex - 1]
        : null;

    $nextLesson = $currentIndex < $totalLessons - 1
        ? $lessons[$currentIndex + 1]
        : null;

    $videoUrl = $lesson->video_url;
    $embedUrl = null;

    if ($videoUrl) {
        $host = parse_url($videoUrl, PHP_URL_HOST);
        $path = parse_url($videoUrl, PHP_URL_PATH);

        if (str_contains($host ?? '', 'youtu.be')) {
            $embedUrl = 'https://www.youtube.com/embed/' . trim($path, '/');
        } elseif (str_contains($host ?? '', 'youtube.com')) {
            parse_str(parse_url($videoUrl, PHP_URL_QUERY) ?? '', $videoQuery);

            if (isset($videoQuery['v'])) {
                $embedUrl = 'https://www.youtube.com/embed/' . $videoQuery['v'];
            } elseif (str_contains($path ?? '', '/embed/')) {
                $embedUrl = $videoUrl;
            } elseif (str_contains($path ?? '', '/shorts/')) {
                $embedUrl = 'https://www.youtube.com/embed/' . basename($path);
            }
        } elseif (str_contains($host ?? '', 'vimeo.com')) {
            $embedUrl = 'https://player.vimeo.com/video/' . basename($path);
        } elseif (str_starts_with($videoUrl, 'https://')) {
            $embedUrl = $videoUrl;
        }
    }
@endphp

<div class="learning-page">

    <div class="learning-top">
        <div>
            <a href="{{ route('student.my-courses') }}" class="back-link">
                ← Kembali ke Course Saya
            </a>

            <div class="course-heading">
                <h1>{{ $course->title }}</h1>
                <p>Instruktur: {{ $course->instructor }}</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="learning-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="learning-layout">

        {{-- AREA PEMBELAJARAN --}}
        <main class="main-panel">

            <div class="video-container">

                <div class="video-player">

                    @if($embedUrl)
                        <iframe
                            src="{{ $embedUrl }}"
                            title="{{ $lesson->title }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    @else
                        <div class="video-placeholder">
                            <div class="play-icon">▶</div>
                            <h3>Video Pembelajaran</h3>
                            <p>Video untuk materi ini belum tersedia.</p>
                        </div>
                    @endif

                </div>

                <div class="video-caption">
                    <div>
                        <strong>{{ $lesson->title }}</strong>
                        <span>Belajar sesuai kecepatanmu sendiri.</span>
                    </div>

                    <span class="lesson-number">
                        Materi {{ $currentIndex + 1 }} dari {{ $totalLessons }}
                    </span>
                </div>

            </div>

            {{-- INFORMASI MATERI --}}
            <div class="lesson-info">

                <div class="section-label">Materi Pembelajaran</div>

                <h2>{{ $lesson->title }}</h2>

                @if($lesson->description)
                    <div class="lesson-description">
                        {{ $lesson->description }}
                    </div>
                @endif

                @if($lesson->content)
                    <div class="lesson-content">
                        {{ $lesson->content }}
                    </div>
                @endif

                <div class="lesson-actions">

                    <div>
                        @if($previousLesson)
                            <a
                                href="{{ route('student.learning', [$course->id, $previousLesson->id]) }}"
                                class="btn-learning btn-secondary-learning">
                                ← Materi Sebelumnya
                            </a>
                        @endif
                    </div>

                    <div>
                        @if($currentProgress && $currentProgress->is_completed)

                            <span class="btn-learning btn-completed">
                                ✓ Materi Selesai
                            </span>

                        @else

                            <form
                                action="{{ route('student.learning.complete', [$course->id, $lesson->id]) }}"
                                method="POST">
                                @csrf

                                <button type="submit" class="btn-learning btn-primary-learning">
                                    Tandai Selesai ✓
                                </button>
                            </form>

                        @endif
                    </div>

                    <div>
                        @if($nextLesson)
                            <a
                                href="{{ route('student.learning', [$course->id, $nextLesson->id]) }}"
                                class="btn-learning btn-secondary-learning">
                                Materi Berikutnya →
                            </a>
                        @endif
                    </div>

                </div>

            </div>

        </main>

        {{-- SIDEBAR MATERI --}}
        <aside class="learning-sidebar">

            <div class="sidebar-header">
                <h3>Materi Course</h3>
                <p>{{ $totalLessons }} materi pembelajaran</p>
            </div>

            <div class="course-progress">

                <div class="progress-info">
                    <span>Progress Belajarmu</span>
                    <strong>{{ $courseProgress }}%</strong>
                </div>

                <div class="progress-track">
                    <div
                        class="progress-fill"
                        style="width: {{ $courseProgress }}%">
                    </div>
                </div>

                <div style="margin-top: 9px; color: #8d9c93; font-size: 10px;">
                    {{ $completedCount }} dari {{ $totalLessons }} materi selesai
                </div>

            </div>

            <div class="lesson-list">

                @forelse($lessons as $index => $item)

                    @php
                        $itemProgress = $progress->get($item->id);
                        $isDone = $itemProgress && $itemProgress->is_completed;
                        $isActive = $item->id === $lesson->id;
                    @endphp

                    <a
                        href="{{ route('student.learning', [$course->id, $item->id]) }}"
                        class="lesson-item {{ $isActive ? 'active' : '' }}">

                        <div class="lesson-status {{ $isDone ? 'done' : '' }}">
                            @if($isDone)
                                ✓
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>

                        <div class="lesson-item-info">
                            <strong>{{ $item->title }}</strong>

                            <span>
                                {{ $isDone ? 'Selesai dipelajari' : ($isActive ? 'Sedang dipelajari' : 'Belum dipelajari') }}
                            </span>
                        </div>

                    </a>

                @empty
                    <p style="padding: 20px; color: #8d9c93; font-size: 12px;">
                        Belum ada materi pembelajaran.
                    </p>
                @endforelse

            </div>

            <div class="sidebar-footer">
                <a href="{{ route('student.my-courses') }}">
                    ← Kembali ke Course Saya
                </a>
            </div>

        </aside>

    </div>

</div>

@endsection