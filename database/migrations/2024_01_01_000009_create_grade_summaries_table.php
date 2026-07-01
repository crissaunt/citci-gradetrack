<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->decimal('weighted_average', 5, 2)->nullable(); // percentage average
            $table->decimal('final_grade', 3, 2)->nullable(); // Philippine scale 1.00–5.00
            $table->string('grade_equivalent', 10)->nullable(); // "Excellent", "Passing", etc.
            $table->boolean('is_passing')->default(true);
            $table->timestamps();

            $table->unique(['student_id', 'subject_id', 'semester_id']);
            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_summaries');
    }
};
