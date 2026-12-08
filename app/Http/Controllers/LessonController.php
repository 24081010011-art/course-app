<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    // Menampilkan ruang belajar
    public function show(Course $course, Lesson $lesson)
    {
        // Pastikan materi memang milik course tersebut
        abort_unless($lesson->course_id === $course->id, 404);

        // Pastikan murid sudah terdaftar dan aktif
        $enrollment = $course->enrollments()
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        abort_unless($enrollment, 403);

        // Mengambil seluruh materi course
        $lessons = $course->lessons()
            ->orderBy('order')
            ->get();

        // Mengambil progres seluruh materi murid
        $progress = auth()->user()
            ->lessonProgress()
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->get()
            ->keyBy('lesson_id');

        // Progres materi yang sedang dibuka
        $currentProgress = $progress->get($lesson->id);

        return view('student.learning', compact(
            'course',
            'lesson',
            'lessons',
            'progress',
            'currentProgress'
        ));
    }

    // Menandai materi sebagai selesai
    public function complete(Course $course, Lesson $lesson)
    {
        abort_unless($lesson->course_id === $course->id, 404);

        // Pastikan murid memiliki akses ke course
        $enrollment = $course->enrollments()
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        abort_unless($enrollment, 403);

        // Simpan progres materi
        auth()->user()->lessonProgress()->updateOrCreate(
            [
                'lesson_id' => $lesson->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        return redirect()
            ->route('student.learning', [$course->id, $lesson->id])
            ->with('success', 'Materi berhasil diselesaikan!');
    }
}