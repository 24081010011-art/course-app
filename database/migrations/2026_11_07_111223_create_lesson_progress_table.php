<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();

            // Murid yang mengerjakan materi
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Materi yang dikerjakan
            $table->foreignId('lesson_id')
                ->constrained('lessons')
                ->cascadeOnDelete();

            // Status penyelesaian materi
            $table->boolean('is_completed')->default(false);

            // Waktu materi diselesaikan
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            // Satu murid hanya memiliki satu catatan untuk setiap materi
            $table->unique(['user_id', 'lesson_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_progress');
    }
};