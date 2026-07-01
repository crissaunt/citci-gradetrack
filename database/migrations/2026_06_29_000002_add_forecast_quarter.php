<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add quarter column to forecasts table.
     */
    public function up(): void
    {
        Schema::table('forecasts', function (Blueprint $table) {
            $table->unsignedTinyInteger('quarter')->nullable()->after('model_version');
            // Update unique constraint to include quarter (null means whole semester)
            $table->dropUnique(['student_id', 'subject_id', 'semester_id']);
            $table->unique(['student_id', 'subject_id', 'semester_id', 'quarter']);
        });
    }

    public function down(): void
    {
        Schema::table('forecasts', function (Blueprint $table) {
            $table->dropUnique(['student_id', 'subject_id', 'semester_id', 'quarter']);
            $table->unique(['student_id', 'subject_id', 'semester_id']);
            $table->dropColumn('quarter');
        });
    }
};
