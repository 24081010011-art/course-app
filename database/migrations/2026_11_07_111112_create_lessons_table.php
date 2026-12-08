<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();

            // Materi milik course tertentu
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            // Informasi materi
            $table->string('title');
            $table->text('description')->nullable();

            // Video pembelajaran
            $table->text('video_url')->nullable();

            // Konten tambahan jika diperlukan
            $table->longText('content')->nullable();

            // Urutan materi dalam course
            $table->unsignedInteger('order')->default(1);

            $table->timestamps();

            // Setiap course tidak boleh memiliki urutan materi yang sama
            $table->unique(['course_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};