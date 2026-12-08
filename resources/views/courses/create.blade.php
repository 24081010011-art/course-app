@extends('layouts.app')

@section('title', 'Create Course')

@section('styles')
<style>
    body {
        background: #0b110e !important;
        color: #e5eae6;
    }

    .course-create-page,
    .course-create-page * {
        box-sizing: border-box;
    }

    .course-create-page {
        min-height: calc(100vh - 60px);
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 80% 0%, rgba(24, 100, 59, .13), transparent 35%),
            #0b110e;
        padding: 42px 5%;
    }

    .create-container {
        max-width: 1250px;
        margin: auto;
        position: relative;
        z-index: 1;
    }

    /* BACKGROUND ANIMATION */

    .course-create-page::before,
    .course-create-page::after {
        content: "";
        position: fixed;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        filter: blur(110px);
        opacity: .09;
        pointer-events: none;
        z-index: 0;
        animation: ambientFloat 12s ease-in-out infinite alternate;
    }

    .course-create-page::before {
        background: #20a75b;
        top: 10%;
        right: -180px;
    }

    .course-create-page::after {
        background: #176c3c;
        bottom: 0;
        left: -180px;
        animation-delay: -5s;
    }

    @keyframes ambientFloat {
        from { transform: translateY(-20px); }
        to { transform: translateY(35px); }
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

    /* HEADER */

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 32px;
        gap: 20px;
    }

    .breadcrumb {
        font-size: 12px;
        color: #829087;
        margin-bottom: 12px;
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
        margin: 0 8px;
        color: #46544b;
    }

    .page-heading h1 {
        color: #f1f5f2 !important;
        font-size: 29px;
        font-weight: 750;
        letter-spacing: -.8px;
        margin: 0 0 8px;
    }

    .page-heading p {
        color: #89968d !important;
        font-size: 13px;
        margin: 0;
        line-height: 1.7;
    }

    .heading-tag {
        border: 1px solid #294b36;
        background: #14251a;
        color: #78d99b;
        font-size: 11px;
        padding: 9px 14px;
        border-radius: 5px;
        white-space: nowrap;
        transition: .25s;
    }

    .heading-tag:hover {
        background: #1d3927;
        border-color: #4b8a5c;
        transform: translateY(-3px);
    }

    /* MAIN LAYOUT */

    .create-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 22px;
        align-items: start;
    }

    .main-panel,
    .side-panel {
        background: rgba(18, 27, 22, .96);
        border: 1px solid #26372c;
        border-radius: 8px;
        transition: border-color .3s, box-shadow .3s;
    }

    .main-panel {
        padding: 30px;
        animation: revealUp .7s ease .15s both;
    }

    .main-panel:hover,
    .side-panel:hover {
        border-color: #3b6247;
        box-shadow: 0 12px 35px rgba(0, 0, 0, .15);
    }

    .side-panel {
        padding: 23px;
        margin-bottom: 16px;
        animation: revealUp .7s ease .25s both;
    }

    /* SECTION */

    .form-section {
        margin-bottom: 30px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 23px;
        padding-bottom: 15px;
        border-bottom: 1px solid #28372d;
    }

    .section-number {
        width: 29px;
        height: 29px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        background: linear-gradient(135deg, #1c3927, #28563a);
        border: 1px solid #315b3e;
        color: #78d99b;
        font-size: 12px;
        font-weight: 700;
        transition: .25s;
    }

    .form-section:hover .section-number {
        transform: rotate(-5deg) scale(1.08);
        background: linear-gradient(135deg, #245037, #347b4c);
    }

    .section-heading h3 {
        font-size: 15px;
        font-weight: 650;
        color: #edf3ee !important;
        margin: 0;
    }

    /* INPUTS */

    .form-group {
        margin-bottom: 21px;
    }

    .form-group label {
        display: block;
        color: #c4cec7 !important;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .required {
        color: #62d58d;
    }

    .form-control {
        display: block;
        width: 100%;
        height: 44px;
        padding: 10px 13px;
        background: #0e1712 !important;
        border: 1px solid #35453a !important;
        border-radius: 5px !important;
        color: #edf3ee !important;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .25s, box-shadow .25s, background .25s;
    }

    .form-control::placeholder {
        color: #647369 !important;
    }

    .form-control:focus {
        border-color: #3cbd70 !important;
        background: #111d15 !important;
        box-shadow: 0 0 0 3px rgba(60, 189, 112, .10),
                    0 0 15px rgba(60, 189, 112, .04) !important;
    }

    select.form-control option {
        background: #121b16;
        color: #edf3ee;
    }

    textarea.form-control {
        height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }

    .form-hint {
        font-size: 11px;
        color: #748279;
        margin-top: 7px;
        line-height: 1.6;
    }

    .error-message {
        color: #f87171;
        font-size: 11px;
        margin-top: 7px;
    }

    /* SIDEBAR */

    .side-panel h3 {
        color: #edf3ee !important;
        font-size: 14px;
        font-weight: 650;
        margin: 0 0 19px;
    }

    .thumbnail-preview {
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #0c1510;
        border: 1px dashed #405849;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 14px;
        border-radius: 5px;
        position: relative;
        transition: border-color .3s, box-shadow .3s;
    }

    .thumbnail-preview:hover {
        border-color: #63c783;
        box-shadow: 0 0 20px rgba(60, 189, 112, .08);
    }

    .thumbnail-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
        animation: imageReveal .4s ease;
    }

    @keyframes imageReveal {
        from {
            opacity: 0;
            transform: scale(1.04);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .upload-placeholder {
        text-align: center;
        color: #849389;
        font-size: 11px;
        line-height: 1.8;
    }

    .upload-icon {
        display: block;
        font-size: 27px;
        color: #56c982;
        margin-bottom: 5px;
    }

    .file-input {
        width: 100%;
        font-size: 11px;
        color: #aab7ae;
    }

    .file-input::file-selector-button {
        background: #1d3827;
        color: #8de4aa;
        border: 1px solid #315b3e;
        border-radius: 4px;
        padding: 8px 12px;
        margin-right: 9px;
        cursor: pointer;
        font-size: 11px;
        transition: .2s;
    }

    .file-input::file-selector-button:hover {
        background: #274a33;
        border-color: #57956a;
    }

    /* PUBLICATION */

    .publish-status {
        display: flex;
        align-items: flex-start;
        gap: 11px;
    }

    .publish-status input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: #38bd70;
        cursor: pointer;
    }

    .publish-status label {
        color: #e0e9e2 !important;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .publish-description {
        margin: 7px 0 0 27px;
        color: #829087;
        font-size: 11px;
        line-height: 1.7;
    }

    .info-box {
        margin-top: 20px;
        padding: 13px;
        background: #17271d;
        border-left: 2px solid #43bd73;
        color: #a5b7aa;
        font-size: 11px;
        line-height: 1.7;
        border-radius: 0 4px 4px 0;
    }

    /* BUTTONS */

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 23px;
        border-top: 1px solid #28372d;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 0 19px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: transform .22s, box-shadow .22s, background .22s;
    }

    .btn:hover {
        transform: translateY(-3px);
    }

    .btn-cancel {
        color: #c0cbc3;
        background: #1a251e;
        border: 1px solid #35453a;
    }

    .btn-cancel:hover {
        color: white;
        background: #26352b;
        border-color: #54705b;
    }

    .btn-submit {
        color: #07150c;
        border: 1px solid #4cce7d;
        background: linear-gradient(110deg, #36b96a, #75df99);
        box-shadow: 0 5px 16px rgba(54, 185, 106, .10);
    }

    .btn-submit:hover {
        background: linear-gradient(110deg, #29a85b, #5bce82);
        box-shadow: 0 7px 20px rgba(55, 190, 107, .20);
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .create-layout {
            grid-template-columns: 1fr;
        }

        .sidebar-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
    }

    @media (max-width: 600px) {
        .course-create-page {
            padding: 25px 16px;
        }

        .page-heading {
            align-items: flex-start;
        }

        .heading-tag {
            display: none;
        }

        .page-heading h1 {
            font-size: 23px;
        }

        .main-panel {
            padding: 20px 16px;
        }

        .form-row,
        .sidebar-column {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn {
            width: 100%;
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

<div class="course-create-page">

    <div class="create-container">

        {{-- HEADER --}}
        <div class="page-heading animate-in delay-1">

            <div>
                <div class="breadcrumb">
                    <a href="{{ route('courses.index') }}">Courses</a>
                    <span>/</span>
                    Create Course
                </div>

                <h1>Create a new course</h1>

                <p>
                    Tambahkan course baru dan bagikan pengetahuan
                    kepada peserta pembelajaran.
                </p>
            </div>

            <div class="heading-tag">
                COURSE MANAGEMENT
            </div>

        </div>


        <form action="{{ route('courses.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="create-layout">

                {{-- MAIN FORM --}}
                <div class="main-panel">

                    {{-- SECTION 1 --}}
                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-number">01</div>
                            <h3>Informasi Course</h3>
                        </div>

                        <div class="form-group">

                            <label for="title">
                                Nama Course <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="form-control"
                                placeholder="Contoh: Complete UI/UX Design Course"
                                value="{{ old('title') }}"
                                required
                            >

                            @error('title')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>


                        <div class="form-group">

                            <label for="description">
                                Deskripsi Course <span class="required">*</span>
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                placeholder="Tuliskan gambaran course, materi yang dipelajari, dan tujuan pembelajaran..."
                                required
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>


                        <div class="form-row">

                            <div class="form-group">

                                <label for="instructor">
                                    Instruktur <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="instructor"
                                    id="instructor"
                                    class="form-control"
                                    placeholder="Nama instruktur"
                                    value="{{ old('instructor') }}"
                                    required
                                >

                                @error('instructor')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror

                            </div>


                            <div class="form-group">

                                <label for="category_id">Kategori</label>

                                <select
                                    name="category_id"
                                    id="category_id"
                                    class="form-control"
                                >

                                    <option value="">Pilih kategori</option>

                                    @foreach($categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                                        >
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('category_id')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- SECTION 2 --}}
                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-number">02</div>
                            <h3>Detail Pembelajaran</h3>
                        </div>

                        <div class="form-row">

                            <div class="form-group">

                                <label for="level">Tingkat Kesulitan</label>

                                <select name="level" id="level" class="form-control">

                                    <option value="Pemula"
                                        {{ old('level', 'Pemula') == 'Pemula' ? 'selected' : '' }}>
                                        Pemula
                                    </option>

                                    <option value="Menengah"
                                        {{ old('level') == 'Menengah' ? 'selected' : '' }}>
                                        Menengah
                                    </option>

                                    <option value="Lanjutan"
                                        {{ old('level') == 'Lanjutan' ? 'selected' : '' }}>
                                        Lanjutan
                                    </option>

                                </select>

                                @error('level')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror

                            </div>


                            <div class="form-group">

                                <label for="duration">Durasi Pembelajaran</label>

                                <input
                                    type="text"
                                    name="duration"
                                    id="duration"
                                    class="form-control"
                                    placeholder="Contoh: 12 jam"
                                    value="{{ old('duration') }}"
                                >

                                @error('duration')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>


                        <div class="form-group">

                            <label for="preview_video_url">
                                URL Video Preview
                            </label>

                            <input
                                type="url"
                                name="preview_video_url"
                                id="preview_video_url"
                                class="form-control"
                                placeholder="https://www.youtube.com/watch?v=..."
                                value="{{ old('preview_video_url') }}"
                            >

                            <div class="form-hint">
                                Link video pengenalan course dari YouTube.
                            </div>

                            @error('preview_video_url')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>


                    {{-- SECTION 3 --}}
                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-number">03</div>
                            <h3>Harga Course</h3>
                        </div>

                        <div class="form-group">

                            <label for="price">
                                Harga (Rupiah) <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="price"
                                id="price"
                                class="form-control"
                                placeholder="Contoh: 150000"
                                min="0"
                                step="1000"
                                value="{{ old('price') }}"
                                required
                            >

                            <div class="form-hint">
                                Masukkan 0 jika course tersedia secara gratis.
                            </div>

                            @error('price')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>


                    {{-- ACTIONS --}}
                    <div class="form-actions">

                        <a href="{{ route('courses.index') }}" class="btn btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-submit">
                            Simpan Course →
                        </button>

                    </div>

                </div>


                {{-- SIDEBAR --}}
                <div class="sidebar-column">

                    {{-- THUMBNAIL --}}
                    <div class="side-panel">

                        <h3>Course Thumbnail</h3>

                        <div class="thumbnail-preview">

                            <div class="upload-placeholder" id="uploadPlaceholder">
                                <span class="upload-icon">▧</span>
                                <div>Preview gambar course</div>
                                <div>16:9 recommended</div>
                            </div>

                            <img
                                id="thumbnailPreview"
                                src=""
                                alt="Thumbnail Preview"
                            >

                        </div>

                        <input
                            type="file"
                            name="thumbnail"
                            id="thumbnail"
                            class="file-input"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <div class="form-hint">
                            JPG, PNG, WEBP · Maksimal 2 MB
                        </div>

                        @error('thumbnail')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- PUBLICATION --}}
                    <div class="side-panel">

                        <h3>Publication</h3>

                        <div class="publish-status">

                            <input
                                type="checkbox"
                                name="is_published"
                                id="is_published"
                                value="1"
                                {{ old('is_published') ? 'checked' : '' }}
                            >

                            <label for="is_published">
                                Publish this course
                            </label>

                        </div>

                        <p class="publish-description">
                            Course akan tersedia dan dapat dilihat
                            oleh peserta setelah dipublikasikan.
                        </p>

                        <div class="info-box">
                            Pastikan informasi course, harga, dan
                            thumbnail sudah benar sebelum diterbitkan.
                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>


<script>
    const thumbnailInput = document.getElementById('thumbnail');
    const thumbnailPreview = document.getElementById('thumbnailPreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');

    thumbnailInput.addEventListener('change', function(event) {

        const file = event.target.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            thumbnailInput.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            thumbnailInput.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            thumbnailPreview.src = e.target.result;
            thumbnailPreview.style.display = 'block';
            uploadPlaceholder.style.display = 'none';
        };

        reader.readAsDataURL(file);

    });
</script>

@endsection