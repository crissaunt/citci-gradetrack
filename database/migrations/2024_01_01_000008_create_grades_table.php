<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->decimal('score', 8, 2)->nullable(); // student's score
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'assessment_id']);
            $table->index('student_id');
            $table->index('assessment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
