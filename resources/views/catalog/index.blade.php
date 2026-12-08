@extends('layouts.app')

@section('title', 'Katalog Course')

@section('styles')
<style>
    body {
        background: #0b110e !important;
        color: #e5eae6;
    }

    .catalog-page,
    .catalog-page * {
        box-sizing: border-box;
    }

    .catalog-page {
        min-height: calc(100vh - 60px);
        padding: 40px 5% 65px;
        background:
            radial-gradient(ellipse at 85% 0%, rgba(24, 100, 59, .12), transparent 35%),
            #0b110e;
    }

    .catalog-container {
        max-width: 1300px;
        margin: auto;
    }

    /* HEADER */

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

    .catalog-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 30px;
    }

    .catalog-header h1 {
        color: #f1f5f2 !important;
        font-size: 29px;
        font-weight: 700;
        letter-spacing: -.8px;
        margin: 0 0 8px;
    }

    .catalog-header p {
        color: #89968d !important;
        font-size: 13px;
        margin: 0;
    }

    .course-total {
        color: #8de4aa;
        background: #1c3927;
        border: 1px solid #315b3e;
        border-radius: 3px;
        padding: 8px 12px;
        font-size: 11px;
        white-space: nowrap;
    }

    /* INTRO BANNER */

    .catalog-banner {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 90% 20%, rgba(76, 205, 121, .18), transparent 30%),
            linear-gradient(110deg, #14271b, #172c20 60%, #193624);
        border: 1px solid #31533b;
        border-radius: 6px;
        padding: 30px 34px;
        margin-bottom: 28px;
    }

    .banner-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .banner-label {
        display: inline-block;
        color: #8de4aa;
        background: rgba(54, 185, 106, .12);
        border: 1px solid rgba(105, 207, 145, .25);
        padding: 6px 10px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .8px;
        margin-bottom: 14px;
    }

    .catalog-banner h2 {
        color: #f1f5f2 !important;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -.5px;
        margin: 0 0 10px;
    }

    .catalog-banner p {
        color: #a4b5a8 !important;
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
    }

    .banner-decoration {
        position: absolute;
        right: 65px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 100px;
        color: rgba(141, 228, 170, .10);
        font-weight: 700;
        pointer-events: none;
    }

    /* FILTER PANEL */

    .filter-panel {
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 6px;
        padding: 20px 22px;
        margin-bottom: 25px;
    }

    .filter-heading {
        margin-bottom: 14px;
    }

    .filter-heading h3 {
        color: #edf3ee !important;
        font-size: 14px;
        font-weight: 650;
        margin: 0 0 5px;
    }

    .filter-heading p {
        color: #829087;
        font-size: 11px;
        margin: 0;
    }

    .filter-form {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) 180px 160px 150px auto;
        gap: 10px;
    }

    .filter-input {
        width: 100%;
        height: 39px;
        padding: 0 12px;
        background: #0e1712 !important;
        border: 1px solid #35453a !important;
        border-radius: 4px !important;
        color: #edf3ee !important;
        font-size: 12px;
        outline: none;
    }

    .filter-input::placeholder {
        color: #647369;
    }

    .filter-input:focus {
        border-color: #3cbd70 !important;
        box-shadow: 0 0 0 3px rgba(60, 189, 112, .08);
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
        height: 39px;
        padding: 0 15px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .btn-filter {
        background: #1c3927;
        color: #8de4aa;
        border: 1px solid #315b3e;
    }

    .btn-filter:hover {
        background: #274a33;
        color: #a8efbb;
    }

    .btn-reset {
        background: transparent;
        color: #9aa89e;
        border: 1px solid #35453a;
    }

    .btn-reset:hover {
        color: white;
        background: #1a251e;
    }

    /* SECTION HEADER */

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
    }

    .section-header h2 {
        color: #edf3ee !important;
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .section-header p {
        color: #829087;
        font-size: 11px;
        margin: 0;
    }

    .result-count {
        color: #8de4aa;
        font-size: 11px;
    }

    /* COURSE GRID */

    .course-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .course-card {
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 6px;
        overflow: hidden;
        transition: transform .25s, border-color .25s, box-shadow .25s;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .course-card:hover {
        transform: translateY(-5px);
        border-color: #438457;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .22);
    }

    /* THUMBNAIL */

    .course-thumbnail {
        width: 100%;
        height: 185px;
        position: relative;
        overflow: hidden;
        background: #1a2920;
    }

    .course-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s;
    }

    .course-card:hover .course-thumbnail img {
        transform: scale(1.05);
    }

    .thumbnail-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #80c997;
        font-size: 45px;
        background:
            radial-gradient(circle at 75% 25%, rgba(91, 190, 119, .18), transparent 35%),
            linear-gradient(135deg, #14251a, #203b29);
    }

    .course-level {
        position: absolute;
        top: 13px;
        left: 13px;
        padding: 6px 9px;
        border-radius: 3px;
        background: rgba(11, 17, 14, .88);
        border: 1px solid rgba(141, 228, 170, .25);
        color: #a5e8b8;
        font-size: 10px;
        font-weight: 600;
        backdrop-filter: blur(5px);
    }

    .course-price {
        position: absolute;
        bottom: 13px;
        right: 13px;
        padding: 6px 10px;
        border-radius: 3px;
        background: rgba(11, 17, 14, .9);
        color: #8de4aa;
        font-size: 11px;
        font-weight: 700;
    }

    /* CARD CONTENT */

    .course-content {
        padding: 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .course-category {
        color: #69cf91;
        font-size: 10px;
        font-weight: 650;
        text-transform: uppercase;
        letter-spacing: .7px;
        margin-bottom: 9px;
    }

    .course-title {
        color: #edf3ee !important;
        font-size: 15px;
        line-height: 1.5;
        font-weight: 700;
        margin: 0 0 9px;
        min-height: 45px;
    }

    .course-description {
        color: #89968d !important;
        font-size: 11px;
        line-height: 1.7;
        margin: 0 0 16px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 37px;
    }

    .course-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 0;
        border-top: 1px solid #28372d;
        border-bottom: 1px solid #28372d;
        margin-top: auto;
    }

    .meta-item {
        color: #9ba99f;
        font-size: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meta-icon {
        color: #69cf91;
        font-size: 13px;
    }

    /* CARD FOOTER */

    .course-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 14px;
    }

    .instructor-info {
        min-width: 0;
    }

    .instructor-label {
        color: #718078;
        font-size: 9px;
        margin-bottom: 4px;
    }

    .instructor-name {
        color: #c4cec7;
        font-size: 11px;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 145px;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 12px;
        background: #1c3927;
        border: 1px solid #315b3e;
        border-radius: 4px;
        color: #8de4aa;
        font-size: 10px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #274a33;
        color: #b0f0c1;
        border-color: #438457;
    }

    /* EMPTY STATE */

    .empty-state {
        text-align: center;
        padding: 70px 20px;
        background: #121b16;
        border: 1px solid #26372c;
        border-radius: 6px;
        grid-column: 1 / -1;
    }

    .empty-icon {
        font-size: 40px;
        color: #69cf91;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        color: #edf3ee !important;
        font-size: 17px;
        margin: 0 0 8px;
    }

    .empty-state p {
        color: #849389;
        font-size: 12px;
        margin: 0 0 20px;
    }

    /* PAGINATION */

    .pagination-section {
        padding: 20px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 10px;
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
    }

    .pagination-section nav span[aria-current="page"] span {
        background: #1c3927 !important;
        border-color: #3cbd70 !important;
        color: #91e5aa !important;
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .course-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 650px) {
        .catalog-page {
            padding: 25px 15px 45px;
        }

        .catalog-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .catalog-header h1 {
            font-size: 24px;
        }

        .catalog-banner {
            padding: 24px 20px;
        }

        .catalog-banner h2 {
            font-size: 20px;
        }

        .banner-decoration {
            right: 15px;
            font-size: 65px;
        }

        .course-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .filter-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .course-thumbnail {
            height: 200px;
        }

        .pagination-section {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endsection


@section('content')

<div class="catalog-page">

    <div class="catalog-container">

        {{-- HEADER --}}
        <div class="catalog-header">

            <div>
                <div class="breadcrumb">
                    Dashboard <span>/</span>
                    <strong>Katalog Course</strong>
                </div>

                <h1>Jelajahi Course</h1>

                <p>
                    Temukan course yang sesuai dengan minat dan kebutuhan belajarmu.
                </p>
            </div>

            <div class="course-total">
                {{ $courses->total() }} Course Tersedia
            </div>

        </div>


        {{-- INTRO BANNER --}}
        <div class="catalog-banner">

            <div class="banner-content">

                <div class="banner-label">
                    COURSEHUB LEARNING
                </div>

                <h2>Mulai Perjalanan Belajarmu</h2>

                <p>
                    Kembangkan kemampuan dan pelajari keterampilan baru melalui
                    berbagai course yang dirancang untuk membantu proses belajarmu.
                    Pilih materi yang sesuai dan mulai belajar sekarang.
                </p>

            </div>

            <div class="banner-decoration">
                LEARN
            </div>

        </div>


        {{-- FILTER --}}
        <div class="filter-panel">

            <div class="filter-heading">
                <h3>Temukan Course</h3>
                <p>Gunakan pencarian dan filter untuk menemukan course yang kamu inginkan.</p>
            </div>

            <form action="{{ route('catalog.index') }}"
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


                <select name="level" class="filter-input">

                    <option value="">Semua Level</option>

                    <option value="Pemula"
                        {{ request('level') == 'Pemula' ? 'selected' : '' }}>
                        Pemula
                    </option>

                    <option value="Menengah"
                        {{ request('level') == 'Menengah' ? 'selected' : '' }}>
                        Menengah
                    </option>

                    <option value="Lanjutan"
                        {{ request('level') == 'Lanjutan' ? 'selected' : '' }}>
                        Lanjutan
                    </option>

                </select>


                <select name="sort" class="filter-input">

                    <option value="latest"
                        {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                        Terbaru
                    </option>

                    <option value="price_low"
                        {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                        Harga Terendah
                    </option>

                    <option value="price_high"
                        {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                        Harga Tertinggi
                    </option>

                    <option value="name"
                        {{ request('sort') == 'name' ? 'selected' : '' }}>
                        Nama A-Z
                    </option>

                </select>


                <div class="filter-buttons">

                    <button type="submit" class="btn-filter">
                        Cari Course
                    </button>

                    <a href="{{ route('catalog.index') }}" class="btn-reset">
                        Reset
                    </a>

                </div>

            </form>

        </div>


        {{-- COURSE SECTION --}}
        <div class="section-header">

            <div>
                <h2>Semua Course</h2>
                <p>Pilih course dan mulai tingkatkan kemampuanmu.</p>
            </div>

            <div class="result-count">
                {{ $courses->total() }} hasil ditemukan
            </div>

        </div>


        {{-- COURSE GRID --}}
        <div class="course-grid">

            @forelse($courses as $course)

                <div class="course-card">

                    {{-- THUMBNAIL --}}
                    <div class="course-thumbnail">

                        @if($course->thumbnail)

                            <img
                                src="{{ asset('storage/' . $course->thumbnail) }}"
                                alt="{{ $course->title }}"
                            >

                        @else

                            <div class="thumbnail-placeholder">
                                ▧
                            </div>

                        @endif


                        <div class="course-level">
                            {{ $course->level ?? 'Umum' }}
                        </div>


                        <div class="course-price">

                            @if($course->price == 0)
                                GRATIS
                            @else
                                Rp{{ number_format($course->price, 0, ',', '.') }}
                            @endif

                        </div>

                    </div>


                    {{-- CONTENT --}}
                    <div class="course-content">

                        <div class="course-category">
                            {{ $course->category->name ?? 'Umum' }}
                        </div>


                        <h3 class="course-title">
                            {{ $course->title }}
                        </h3>


                        <p class="course-description">
                            {{ $course->description ?: 'Pelajari materi dan keterampilan baru melalui course ini.' }}
                        </p>


                        {{-- META --}}
                        <div class="course-meta">

                            <div class="meta-item">
                                <span class="meta-icon">◷</span>

                                {{ $course->duration ?: 'Durasi fleksibel' }}
                            </div>

                            <div class="meta-item">
                                <span class="meta-icon">▤</span>

                                Materi Pembelajaran
                            </div>

                        </div>


                        {{-- FOOTER --}}
                        <div class="course-footer">

                            <div class="instructor-info">

                                <div class="instructor-label">
                                    INSTRUKTUR
                                </div>

                                <div class="instructor-name">
                                    {{ $course->instructor }}
                                </div>

                            </div>


                            <a
                                href="{{ route('courses.show', $course->id) }}"
                                class="btn-detail"
                            >
                                Lihat Detail
                                <span>→</span>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="empty-state">

                    <div class="empty-icon">
                        ▤
                    </div>

                    <h3>Course Tidak Ditemukan</h3>

                    <p>
                        Belum ada course yang sesuai dengan pencarian atau filter yang kamu pilih.
                    </p>

                    <a href="{{ route('catalog.index') }}" class="btn-reset">
                        Reset Pencarian
                    </a>

                </div>

            @endforelse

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

@endsection