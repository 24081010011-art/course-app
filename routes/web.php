<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\PaymentController;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN & STUDENT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = auth()->user();


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    if ($user->role === 'admin') {

        $totalCourses = Course::count();

        $publishedCourses = Course::where('is_published', true)
            ->count();

        $draftCourses = Course::where('is_published', false)
            ->count();


        // Filter course berdasarkan status
        $query = Course::query();

        if (request('status') === 'published') {
            $query->where('is_published', true);

        } elseif (request('status') === 'draft') {
            $query->where('is_published', false);
        }

        $courses = $query->latest()
            ->paginate(5)
            ->withQueryString();


        return view('dashboard', compact(
            'totalCourses',
            'publishedCourses',
            'draftCourses',
            'courses'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD STUDENT
    |--------------------------------------------------------------------------
    */

    // Ambil seluruh enrollment aktif milik student
    $enrollments = Enrollment::with([
        'course.category',
        'course.lessons'
    ])
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->latest()
        ->get();


    // Ambil semua ID materi dari course yang diikuti
    $lessonIds = $enrollments->flatMap(function ($enrollment) {

        return $enrollment->course
            ? $enrollment->course->lessons->pluck('id')
            : collect();

    })->unique();


    // Ambil materi yang sudah diselesaikan
    $completedLessons = LessonProgress::where('user_id', $user->id)
        ->whereIn('lesson_id', $lessonIds)
        ->where('is_completed', true)
        ->get()
        ->keyBy('lesson_id');


    // Hitung progress masing-masing course
    foreach ($enrollments as $enrollment) {

        $course = $enrollment->course;

        if (!$course) {
            $enrollment->progress_percentage = 0;
            continue;
        }

        $totalLessons = $course->lessons->count();

        $completedCount = $course->lessons->filter(function ($lesson) use ($completedLessons) {

            return $completedLessons->has($lesson->id);

        })->count();


        $enrollment->progress_percentage = $totalLessons > 0
            ? round(($completedCount / $totalLessons) * 100)
            : 0;
    }


    /*
    |--------------------------------------------------------------------------
    | RECENT LEARNING ACTIVITIES
    |--------------------------------------------------------------------------
    */

    $recentActivities = LessonProgress::with([
        'lesson.course'
    ])
        ->where('user_id', $user->id)
        ->where('is_completed', true)
        ->latest('completed_at')
        ->take(5)
        ->get()
        ->map(function ($progress) {

            $lessonTitle = $progress->lesson->title ?? 'Materi';
            $courseTitle = $progress->lesson->course->title ?? 'Course';

            return [
                'description' => 'Menyelesaikan materi "' .
                    $lessonTitle .
                    '" pada course "' .
                    $courseTitle . '"',

                'created_at' => $progress->completed_at,
            ];
        });


    // Tampilkan dashboard student
    return view('dashboard.student', compact(
        'enrollments',
        'recentActivities'
    ));

})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| COURSE MANAGEMENT - ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
        ->name('courses.edit');

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->name('courses.update');

    Route::patch('/courses/{course}', [CourseController::class, 'update']);

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

});


/*
|--------------------------------------------------------------------------
| COURSE DETAIL
|--------------------------------------------------------------------------
*/

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->middleware('auth')
    ->name('courses.show');


/*
|--------------------------------------------------------------------------
| COURSE CATALOG
|--------------------------------------------------------------------------
*/

Route::get('/catalog', [CourseController::class, 'catalog'])
    ->middleware('auth')
    ->name('catalog.index');


/*
|--------------------------------------------------------------------------
| COURSE ENROLLMENT
|--------------------------------------------------------------------------
*/

Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])
    ->middleware('auth')
    ->name('courses.enroll');


/*
|--------------------------------------------------------------------------
| MY COURSES
|--------------------------------------------------------------------------
*/

Route::get('/my-courses', [CourseController::class, 'myCourses'])
    ->middleware('auth')
    ->name('student.my-courses');


/*
|--------------------------------------------------------------------------
| LEARNING ROOM
|--------------------------------------------------------------------------
*/

Route::get('/learn/{course}/{lesson}', [LessonController::class, 'show'])
    ->middleware('auth')
    ->name('student.learning');


/*
|--------------------------------------------------------------------------
| COMPLETE LESSON
|--------------------------------------------------------------------------
*/

Route::post('/learn/{course}/{lesson}/complete', [LessonController::class, 'complete'])
    ->middleware('auth')
    ->name('student.learning.complete');

/*
|--------------------------------------------------------------------------
| PAYMENT
|--------------------------------------------------------------------------
*/

// Checkout pembayaran
Route::get('/payment/checkout/{course}', [PaymentController::class, 'checkout'])
    ->middleware('auth')
    ->name('payment.checkout');

// Halaman setelah kembali dari Midtrans
Route::get('/payment/finish', [PaymentController::class, 'finish'])
    ->middleware('auth')
    ->name('payment.finish');

// Notifikasi pembayaran dari Midtrans
Route::post('/payment/notification', [PaymentController::class, 'notification'])
    ->name('payment.notification');