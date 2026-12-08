@extends('layouts.app')

@section('title', 'Course Saya')

@section('styles')
<style>
    .my-courses-page {
        max-width: 1300px;
        margin: auto;
        padding: 55px 5% 80px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 35px;
    }

    .heading-label {
        color: #70d997;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .page-heading h1 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 31px;
        font-weight: 800;
        letter-spacing: -1.2px;
        color: #edf3ee;
        margin-bottom: 9px;
    }

    .page-heading p {
        color: #89968d;
        font-size: 13px;
        line-height: 1.7;
    }

    .browse-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 17px;
        border: 1px solid #315d40;
        border-radius: 5px;
        color: #9aeab2;
        background: rgba(54, 200, 121, .08);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .25s;
        white-space: nowrap;
    }

    .browse-button:hover {
        background: rgba(54, 200, 121, .16);
        border-color: #49c77a;
        transform: translateY(-2px);
    }

    .summary-card {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 22px 25px;
        background: linear-gradient(110deg, #14291b, #142019);
        border: 1px solid #294b34;
        border-radius: 8px;
        margin-bottom: 35px;
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(54, 200, 121, .13);
        border: 1px solid rgba(54, 200, 121, .22);
        border-radius: 7px;
        color: #78dda0;
        flex-shrink: 0;
    }

    .summary-icon svg {
        width: 23px;
        height: 23px;
        stroke: currentColor;
    }

    .summary-info span {
        display: block;
        color: #829087;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .summary-info strong {
        color: #edf3ee;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 22px;
        font-weight: 800;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 19px;
    }

    .section-heading h2 {
        color: #edf3ee;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 17px;
        font-weight: 800;
    }

    .section-heading span {
        color: #748278;
        font-size: 11px;
    }

    .course-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .course-card {
        overflow: hidden;
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 7px;
        transition: transform .3s, border-color .3s, box-shadow .3s;
    }

    .course-card:hover {
        transform: translateY(-5px);
        border-color: #3b7650;
        box-shadow: 0 15px 35px rgba(0, 0, 0, .2);
    }

    .course-thumbnail {
        position: relative;
        width: 100%;
        height: 185px;
        background: #1b2b20;
        overflow: hidden;
    }

    .course-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s;
    }

    .course-card:hover .course-thumbnail img {
        transform: scale(1.05);
    }

    .course-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #1c3826, #142219);
        color: #63c985;
    }

    .course-placeholder svg {
        width: 48px;
        height: 48px;
        stroke: currentColor;
        opacity: .8;
    }

    .active-badge {
        position: absolute;
        top: 13px;
        right: 13px;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 4px;
        color: #9aeab2;
        background: rgba(13, 35, 20, .92);
        border: 1px solid rgba(91, 190, 119, .35);
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .active-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #55d887;
    }

    .course-content {
        padding: 19px;
    }

    .course-category {
        color: #75d995;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .8px;
        margin-bottom: 10px;
    }

    .course-title {
        min-height: 48px;
        color: #edf3ee;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.5;
        margin-bottom: 9px;
    }

    .course-instructor {
        color: #89968d;
        font-size: 11px;
        margin-bottom: 17px;
    }

    .course-instructor span {
        color: #c1cec4;
    }

    .course-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 17px;
        border-bottom: 1px solid #26372c;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #89968d;
        font-size: 10px;
    }

    .meta-item svg {
        width: 14px;
        height: 14px;
        stroke: #77ca91;
    }

    /* LEARNING PROGRESS */

    .progress-section {
        padding: 17px 0;
        border-bottom: 1px solid #26372c;
    }

    .progress-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .progress-heading span {
        color: #89968d;
        font-size: 10px;
    }

    .progress-heading strong {
        color: #78dda0;
        font-size: 12px;
        font-weight: 800;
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
        background: linear-gradient(90deg, #249b59, #70d997);
        border-radius: 20px;
        transition: width .5s ease;
    }

    .progress-detail {
        display: flex;
        justify-content: space-between;
        margin-top: 9px;
        color: #718077;
        font-size: 10px;
    }

    .course-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-top: 16px;
    }

    .enrolled-date {
        color: #718077;
        font-size: 9px;
    }

    .start-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 4px;
        background: linear-gradient(110deg, #36c879, #249b59);
        color: #07140b;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        transition: .25s;
        white-space: nowrap;
    }

    .start-button:hover {
        box-shadow: 0 5px 17px rgba(54, 200, 121, .2);
        transform: translateY(-2px);
    }

    .completed-button {
        background: #203c2b;
        color: #9aeab2;
        border: 1px solid #326346;
    }

    .disabled-button {
        background: #26342b;
        color: #829087;
        cursor: not-allowed;
    }

    .empty-state {
        padding: 65px 20px;
        text-align: center;
        background: #121b16;
        border: 1px dashed #34483a;
        border-radius: 8px;
    }

    .empty-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1a2d20;
        border-radius: 50%;
        color: #77d798;
    }

    .empty-icon svg {
        width: 32px;
        height: 32px;
        stroke: currentColor;
    }

    .empty-state h3 {
        color: #edf3ee;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 18px;
        margin-bottom: 10px;
    }

    .empty-state p {
        max-width: 390px;
        margin: auto;
        color: #89968d;
        font-size: 12px;
        line-height: 1.8;
    }

    .empty-state .browse-button {
        margin-top: 22px;
    }

    .pagination-wrapper {
        margin-top: 30px;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper nav > div:first-child {
        display: none;
    }

    .pagination-wrapper nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pagination-wrapper a,
    .pagination-wrapper span[aria-current="page"] span,
    .pagination-wrapper span[aria-disabled="true"] span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 35px;
        height: 35px;
        padding: 0 11px;
        border: 1px solid #304337;
        border-radius: 4px;
        background: #142019;
        color: #a9b8ad;
        font-size: 11px;
    }

    .pagination-wrapper span[aria-current="page"] span {
        background: #258e50;
        border-color: #258e50;
        color: white;
    }

    .pagination-wrapper a:hover {
        border-color: #55c77d;
        color: #9aeab2;
    }

    @media (max-width: 1000px) {
        .course-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .my-courses-page {
            padding: 35px 18px 55px;
        }

        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-heading h1 {
            font-size: 25px;
        }

        .course-grid {
            grid-template-columns: 1fr;
        }

        .course-thumbnail {
            height: 200px;
        }

        .summary-card {
            padding: 18px;
        }
    }
</style>
@endsection


@section('content')

<div class="my-courses-page">

    <div class="page-heading">
        <div>
            <div class="heading-label">Learning Space</div>
            <h1>Course Saya</h1>
            <p>
                Lanjutkan perjalanan belajarmu dan kembangkan kemampuan
                melalui course yang sudah kamu ikuti.
            </p>
        </div>

        <a href="{{ route('catalog.index') }}" class="browse-button">
            Jelajahi Course <span>→</span>
        </a>
    </div>

    <div class="summary-card">
        <div class="summary-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                <path d="M8 7h8M8 11h6"/>
            </svg>
        </div>

        <div class="summary-info">
            <span>Total Course Aktif</span>
            <strong>{{ $enrollments->total() }}</strong>
        </div>
    </div>

    <div class="section-heading">
        <h2>Course yang Diikuti</h2>
        <span>{{ $enrollments->total() }} course ditemukan</span>
    </div>

    @if($enrollments->count() > 0)

        <div class="course-grid">

            @foreach($enrollments as $enrollment)

                @php
                    $course = $enrollment->course;

                    $lessons = $course->lessons;

                    $completedLessonIds = auth()->user()
                        ->lessonProgress()
                        ->whereIn('lesson_id', $lessons->pluck('id'))
                        ->where('is_completed', true)
                        ->pluck('lesson_id');

                    $totalLessons = $lessons->count();
                    $completedCount = $completedLessonIds->count();

                    $progressPercentage = $totalLessons > 0
                        ? round(($completedCount / $totalLessons) * 100)
                        : 0;

                    $nextLesson = $lessons->first(function ($item) use ($completedLessonIds) {
                        return !$completedLessonIds->contains($item->id);
                    });

                    $firstLesson = $lessons->first();

                    $targetLesson = $nextLesson ?? $firstLesson;

                    $isCourseCompleted = $totalLessons > 0
                        && $completedCount === $totalLessons;
                @endphp

                <div class="course-card">

                    <div class="course-thumbnail">

                        @if($course->thumbnail)
                            <img
                                src="{{ asset('storage/' . $course->thumbnail) }}"
                                alt="{{ $course->title }}"
                            >
                        @else
                            <div class="course-placeholder">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.5" stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                                </svg>
                            </div>
                        @endif

                        <div class="active-badge">
                            <span class="active-dot"></span>
                            Aktif
                        </div>

                    </div>

                    <div class="course-content">

                        <div class="course-category">
                            {{ $course->category->name ?? 'General' }}
                        </div>

                        <h3 class="course-title">
                            {{ $course->title }}
                        </h3>

                        <div class="course-instructor">
                            Instructor:
                            <span>{{ $course->instructor }}</span>
                        </div>

                        <div class="course-meta">

                            <div class="meta-item">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8" stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                                {{ $course->duration ?: 'Durasi fleksibel' }}
                            </div>

                            <div class="meta-item">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8" stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="m5 8 7-5 7 5"/>
                                    <path d="M5 8v12h14V8"/>
                                    <path d="M9 20v-7h6v7"/>
                                </svg>
                                {{ $course->level ?: 'Semua level' }}
                            </div>

                        </div>

                        {{-- PROGRESS BELAJAR --}}
                        <div class="progress-section">

                            <div class="progress-heading">
                                <span>Progress Belajar</span>
                                <strong>{{ $progressPercentage }}%</strong>
                            </div>

                            <div class="progress-track">
                                <div
                                    class="progress-fill"
                                    style="width: {{ $progressPercentage }}%">
                                </div>
                            </div>

                            <div class="progress-detail">
                                <span>{{ $completedCount }} dari {{ $totalLessons }} materi selesai</span>

                                @if($isCourseCompleted)
                                    <span>Course selesai</span>
                                @elseif($totalLessons === 0)
                                    <span>Belum tersedia</span>
                                @else
                                    <span>{{ $totalLessons - $completedCount }} materi tersisa</span>
                                @endif
                            </div>

                        </div>

                        <div class="course-footer">

                            <span class="enrolled-date">
                                Bergabung
                                {{ $enrollment->enrolled_at
                                    ? $enrollment->enrolled_at->format('d M Y')
                                    : '-' }}
                            </span>

                            @if($targetLesson)

                                <a
                                    href="{{ route('student.learning', [$course->id, $targetLesson->id]) }}"
                                    class="start-button {{ $isCourseCompleted ? 'completed-button' : '' }}"
                                >
                                    @if($isCourseCompleted)
                                        Ulangi Belajar
                                    @elseif($completedCount > 0)
                                        Lanjutkan Belajar
                                    @else
                                        Mulai Belajar
                                    @endif
                                    <span>→</span>
                                </a>

                            @else

                                <span class="start-button disabled-button">
                                    Materi Belum Tersedia
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        @if($enrollments->hasPages())
            <div class="pagination-wrapper">
                {{ $enrollments->links() }}
            </div>
        @endif

    @else

        <div class="empty-state">

            <div class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="1.6" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                    <path d="M8 7h8M8 11h5"/>
                </svg>
            </div>

            <h3>Belum Ada Course</h3>

            <p>
                Kamu belum memiliki course aktif.
                Jelajahi katalog dan temukan course yang sesuai
                dengan minat serta tujuan belajarmu.
            </p>

            <a href="{{ route('catalog.index') }}" class="browse-button">
                Jelajahi Katalog Course →
            </a>

        </div>

    @endif

</div>

@endsection