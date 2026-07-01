<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update assessments table to include quarter
        Schema::table('assessments', function (Blueprint $table) {
            if (!Schema::hasColumn('assessments', 'quarter')) {
                $table->unsignedTinyInteger('quarter')->default(1)->after('subject_id');
            }
        });

        // 2. Update grade_summaries table
        Schema::table('grade_summaries', function (Blueprint $table) {
            // Change final_grade to decimal(5,2) to accommodate DepEd grades (60.00 - 100.00)
            $table->decimal('final_grade', 5, 2)->nullable()->change();

            // Increase grade_equivalent column size to fit DepEd ratings (e.g., "Very Satisfactory")
            $table->string('grade_equivalent', 50)->nullable()->change();

            // Ensure quarter column exists
            if (!Schema::hasColumn('grade_summaries', 'quarter')) {
                $table->unsignedTinyInteger('quarter')->nullable()->after('semester_id');
            }

            // Drop the old unique key that didn't include quarter
            // Note: In Laravel/Doctrine, dropping unique keys might require knowing the exact index name.
            // By default, Laravel names it: grade_summaries_student_id_subject_id_semester_id_unique
            try {
                $table->dropUnique('grade_summaries_student_id_subject_id_semester_id_unique');
            } catch (\Exception $e) {
                // Ignore if it doesn't exist
            }

            // Create a new unique constraint including quarter
            $table->unique(['student_id', 'subject_id', 'semester_id', 'quarter'], 'gs_student_subject_semester_quarter_unique');
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            if (Schema::hasColumn('assessments', 'quarter')) {
                $table->dropColumn('quarter');
            }
        });

        Schema::table('grade_summaries', function (Blueprint $table) {
            $table->decimal('final_grade', 3, 2)->nullable()->change();

            try {
                $table->dropUnique('gs_student_subject_semester_quarter_unique');
            } catch (\Exception $e) {}

            if (Schema::hasColumn('grade_summaries', 'quarter')) {
                $table->dropColumn('quarter');
            }

            $table->unique(['student_id', 'subject_id', 'semester_id']);
        });
    }
};
