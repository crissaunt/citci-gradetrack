<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "1st Semester", "2nd Semester", "Summer"
            $table->string('school_year', 9); // e.g., "2024-2025"
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->timestamps();

            $table->unique(['name', 'school_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semesters');
    }
};
