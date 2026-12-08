<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Enrollment;

class CourseController extends Controller
{
    public function myCourses()
    {
        $enrollments = Enrollment::with('course')
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->latest()
            ->paginate(6);

        return view('student.my-courses', compact('enrollments'));
    }

    // CATALOG - Menampilkan course user
    public function catalog(Request $request)
    {
        // Hanya menampilkan course yang sudah dipublikasikan
        $query = Course::with('category')
            ->where('is_published', true);

        // Pencarian berdasarkan judul atau instruktur
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('instructor', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Pengurutan course
        switch ($request->get('sort', 'latest')) {

            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'name':
                $query->orderBy('title', 'asc');
                break;

            default:
                $query->latest();
                break;
        }

        // Pagination
        $courses = $query->paginate(9)->withQueryString();

        // Data kategori untuk filter
        $categories = Category::orderBy('name')->get();

        return view('catalog.index', compact(
            'courses',
            'categories'
        ));
    }

    // READ - Menampilkan course dan fitur pencarian
   public function index(Request $request)
    {
        $query = Course::with('category');

        // Pencarian berdasarkan nama course atau instruktur
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('instructor', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter tingkat kesulitan
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Filter status publikasi
        if ($request->filled('status')) {
            $query->where(
                'is_published',
                $request->status === 'published'
            );
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    // Menampilkan form tambah course
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('courses.create', compact('categories'));
    }

    // CREATE - Menyimpan course baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'preview_video_url' => 'nullable|url',
            'level' => 'required|in:Pemula,Menengah,Lanjutan',
            'duration' => 'nullable|string|max:100',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('courses/thumbnails', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published');

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course berhasil ditambahkan.');
    }

    // READ - Menampilkan detail course
    public function show(Course $course)
    {
        $enrollment = auth()->user()
            ->enrollments()
            ->where('course_id', $course->id)
            ->first();

        return view('courses.show', compact(
            'course',
            'enrollment'
        ));
    }

    // Menampilkan form edit course
    public function edit(Course $course)
    {
        $categories = Category::orderBy('name')->get();

        return view('courses.edit', compact(
            'course',
            'categories'
        ));
    }

    // UPDATE - Memperbarui course
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'preview_video_url' => 'nullable|url',
            'level' => 'required|in:Pemula,Menengah,Lanjutan',
            'duration' => 'nullable|string|max:100',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('thumbnail')) {

            // Hapus thumbnail lama
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }

            // Simpan thumbnail baru
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('courses/thumbnails', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published');

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course berhasil diperbarui.');
    }

    // DELETE - Menghapus course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course berhasil dihapus.');
    }

    // ENROLLMENT - Pendaftaran course oleh student
    public function enroll(Course $course)
    {
        $user = auth()->user();

        // Hanya student yang boleh mendaftar
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin tidak dapat mendaftar course.');
        }

        // Pastikan course sudah dipublikasikan
        if (!$course->is_published) {
            return back()->with('error', 'Course ini belum tersedia.');
        }

        // Cek apakah sudah pernah mendaftar
        $existingEnrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {

            if ($existingEnrollment->status === 'active') {
                return back()->with(
                    'info',
                    'Kamu sudah terdaftar di course ini.'
                );
            }

            return back()->with(
                'info',
                'Pendaftaran kamu masih menunggu pembayaran.'
            );
        }

        // Course gratis langsung aktif
        // Course berbayar menunggu pembayaran
        $isFree = (float) $course->price <= 0;

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => $isFree ? 'active' : 'pending',
            'enrolled_at' => $isFree ? now() : null,
        ]);

        if ($isFree) {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Berhasil mendaftar course! Selamat belajar.');
        }

        return back()->with(
            'success',
            'Pendaftaran berhasil dibuat. Silakan lanjutkan ke pembayaran.'
        );
    }
}