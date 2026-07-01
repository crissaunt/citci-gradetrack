<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., "Written Works", "Performance Tasks", "Major Exams"
            $table->enum('type', ['written_works', 'performance_tasks', 'major_exams', 'other'])->default('other');
            $table->decimal('weight', 5, 2); // percentage weight, e.g., 30.00
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('subject_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_categories');
    }
};
