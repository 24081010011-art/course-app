@extends('layouts.app')

@section('title', 'Edit Course')

@section('styles')
<style>
    body {
        background: #0b110e !important;
        color: #e5eae6;
    }

    .course-edit-page,
    .course-edit-page * {
        box-sizing: border-box;
    }

    .course-edit-page {
        min-height: calc(100vh - 60px);
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 80% 0%, rgba(24, 100, 59, .12), transparent 35%),
            #0b110e;
        padding: 42px 5%;
        color: #e5eae6;
    }

    .course-edit-page::before,
    .course-edit-page::after {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        filter: blur(100px);
        opacity: .12;
        z-index: -1;
        pointer-events: none;
        animation: ambientFloat 12s ease-in-out infinite alternate;
    }

    .course-edit-page::before {
        background: #21a65b;
        top: -180px;
        right: -100px;
    }

    .course-edit-page::after {
        background: #126d42;
        bottom: -200px;
        left: -150px;
        animation-delay: -5s;
    }

    @keyframes ambientFloat {
        from { transform: translate(0, 0) scale(1); }
        to { transform: translate(45px, 35px) scale(1.2); }
    }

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

    @keyframes imageReveal {
        from {
            opacity: 0;
            transform: scale(1.06);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .edit-container {
        max-width: 1250px;
        margin: auto;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 32px;
        animation: revealUp .6s ease both;
    }

    .breadcrumb {
        font-size: 12px;
        color: #829087;
        margin-bottom: 12px;
    }

    .breadcrumb a {
        color: #69cf91;
        text-decoration: none;
        transition: color .2s;
    }

    .breadcrumb a:hover {
        color: #a0f0b9;
    }

    .breadcrumb span {
        margin: 0 8px;
        color: #46544b;
    }

    .page-heading h1 {
        color: #f1f5f2 !important;
        font-size: 29px;
        font-weight: 700;
        letter-spacing: -.8px;
        margin: 0 0 8px;
    }

    .page-heading p {
        color: #89968d !important;
        font-size: 13px;
        margin: 0;
    }

    .heading-tag {
        border: 1px solid #294b36;
        background: #14251a;
        color: #78d99b;
        font-size: 11px;
        padding: 8px 13px;
        border-radius: 4px;
        white-space: nowrap;
        transition: .3s;
    }

    .heading-tag:hover {
        background: #1b3524;
        border-color: #4a9d65;
        box-shadow: 0 0 18px rgba(60, 189, 112, .12);
    }

    .edit-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 22px;
        align-items: start;
    }

    .main-panel,
    .side-panel {
        background: rgba(18, 27, 22, .94);
        border: 1px solid #26372c;
        border-radius: 7px;
        transition: border-color .3s, box-shadow .3s;
    }

    .main-panel {
        padding: 30px;
        animation: revealUp .7s ease .1s both;
    }

    .main-panel:hover,
    .side-panel:hover {
        border-color: #365d42;
        box-shadow: 0 12px 35px rgba(0, 0, 0, .12);
    }

    .side-panel {
        padding: 23px;
        margin-bottom: 16px;
        animation: revealUp .7s ease both;
    }

    .side-panel:nth-child(1) {
        animation-delay: .2s;
    }

    .side-panel:nth-child(2) {
        animation-delay: .3s;
    }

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
        width: 27px;
        height: 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        background: #1c3927;
        color: #78d99b;
        font-size: 12px;
        font-weight: 700;
        transition: .3s;
    }

    .section-heading:hover .section-number {
        transform: rotate(-8deg) scale(1.1);
        background: #285638;
        box-shadow: 0 0 15px rgba(60, 189, 112, .18);
    }

    .section-heading h3 {
        font-size: 15px;
        font-weight: 650;
        color: #edf3ee !important;
        margin: 0;
    }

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
        height: 43px;
        padding: 10px 13px;
        background: #0e1712 !important;
        border: 1px solid #35453a !important;
        border-radius: 4px !important;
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
        background: #101d15 !important;
        box-shadow: 0 0 0 3px rgba(60, 189, 112, .09),
                    0 0 15px rgba(60, 189, 112, .05) !important;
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
        border-radius: 4px;
        transition: border-color .3s, box-shadow .3s;
    }

    .thumbnail-preview:hover {
        border-color: #59c981;
        box-shadow: 0 0 18px rgba(60, 189, 112, .1);
    }

    .thumbnail-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        animation: imageReveal .4s ease both;
        transition: transform .4s;
    }

    .thumbnail-preview:hover img {
        transform: scale(1.04);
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
        border-radius: 3px;
        padding: 8px 12px;
        margin-right: 9px;
        cursor: pointer;
        font-size: 11px;
        transition: .2s;
    }

    .file-input::file-selector-button:hover {
        background: #274a33;
        border-color: #4cce7d;
    }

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
        transition: background .3s;
    }

    .info-box:hover {
        background: #1b3022;
    }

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
        min-height: 40px;
        padding: 0 19px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: transform .25s, background .25s, box-shadow .25s;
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
        border-color: #526b58;
    }

    .btn-submit {
        color: #07150c;
        border: 1px solid #4cce7d;
        background: linear-gradient(110deg, #36b96a, #75df99);
    }

    .btn-submit:hover {
        background: linear-gradient(110deg, #29a85b, #5bce82);
        box-shadow: 0 6px 20px rgba(55, 190, 107, .2);
    }

    .btn-submit:active {
        transform: translateY(0) scale(.98);
    }

    @media (max-width: 900px) {
        .edit-layout {
            grid-template-columns: 1fr;
        }

        .sidebar-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
    }

    @media (max-width: 600px) {
        .course-edit-page {
            padding: 25px 16px;
        }

        .page-heading h1 {
            font-size: 23px;
        }

        .heading-tag {
            display: none;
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
        .course-edit-page *,
        .course-edit-page::before,
        .course-edit-page::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')

<div class="course-edit-page">
    <div class="edit-container">

        <div class="page-heading">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('courses.index') }}">Courses</a>
                    <span>/</span>
                    Edit Course
                </div>

                <h1>Edit course</h1>
                <p>Perbarui informasi dan pengaturan course yang sudah tersedia.</p>
            </div>

            <div class="heading-tag">
                COURSE MANAGEMENT
            </div>
        </div>

        <form action="{{ route('courses.update', $course->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="edit-layout">

                <div class="main-panel">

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
                                value="{{ old('title', $course->title) }}"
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
                                required
                            >{{ old('description', $course->description) }}</textarea>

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
                                    value="{{ old('instructor', $course->instructor) }}"
                                    required
                                >

                                @error('instructor')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="category_id">Kategori</label>

                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">Pilih kategori</option>

                                    @foreach($categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}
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
                                        {{ old('level', $course->level) == 'Pemula' ? 'selected' : '' }}>
                                        Pemula
                                    </option>

                                    <option value="Menengah"
                                        {{ old('level', $course->level) == 'Menengah' ? 'selected' : '' }}>
                                        Menengah
                                    </option>

                                    <option value="Lanjutan"
                                        {{ old('level', $course->level) == 'Lanjutan' ? 'selected' : '' }}>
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
                                    value="{{ old('duration', $course->duration) }}"
                                    placeholder="Contoh: 12 jam"
                                >

                                @error('duration')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="preview_video_url">URL Video Preview</label>

                            <input
                                type="url"
                                name="preview_video_url"
                                id="preview_video_url"
                                class="form-control"
                                value="{{ old('preview_video_url', $course->preview_video_url) }}"
                                placeholder="https://www.youtube.com/watch?v=..."
                            >

                            <div class="form-hint">
                                Link video pengenalan course dari YouTube.
                            </div>

                            @error('preview_video_url')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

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
                                min="0"
                                step="1000"
                                value="{{ old('price', $course->price) }}"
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

                    <div class="form-actions">
                        <a href="{{ route('courses.index') }}" class="btn btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-submit">
                            Simpan Perubahan →
                        </button>
                    </div>

                </div>

                <div class="sidebar-column">

                    <div class="side-panel">
                        <h3>Course Thumbnail</h3>

                        <div class="thumbnail-preview">
                            @if($course->thumbnail)
                                <img
                                    id="thumbnailPreview"
                                    src="{{ asset('storage/' . $course->thumbnail) }}"
                                    alt="Course Thumbnail"
                                >
                            @else
                                <div class="upload-placeholder" id="uploadPlaceholder">
                                    <span class="upload-icon">▧</span>
                                    <div>Belum ada thumbnail</div>
                                    <div>16:9 recommended</div>
                                </div>

                                <img
                                    id="thumbnailPreview"
                                    src=""
                                    alt="Course Thumbnail"
                                    style="display:none;"
                                >
                            @endif
                        </div>

                        <input
                            type="file"
                            name="thumbnail"
                            id="thumbnail"
                            class="file-input"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <div class="form-hint">
                            Pilih gambar baru jika ingin mengganti thumbnail.
                            JPG, PNG, WEBP · Maksimal 2 MB.
                        </div>

                        @error('thumbnail')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="side-panel">
                        <h3>Publication</h3>

                        <div class="publish-status">
                            <input
                                type="checkbox"
                                name="is_published"
                                id="is_published"
                                value="1"
                                {{ old('is_published', $course->is_published) ? 'checked' : '' }}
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
                            Perubahan status publikasi akan langsung
                            diterapkan setelah course diperbarui.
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

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format gambar harus JPG, PNG, atau WEBP.');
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

            if (uploadPlaceholder) {
                uploadPlaceholder.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });
</script>

@endsection