<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., "Quiz 1", "Midterm Exam"
            $table->decimal('total_score', 8, 2)->default(100); // max possible score
            $table->date('date_given')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['subject_id', 'assessment_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
