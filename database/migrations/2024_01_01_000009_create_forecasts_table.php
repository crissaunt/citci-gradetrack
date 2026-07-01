<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create forecasts table.
     * Stores ML prediction results for student academic performance.
     */
    public function up(): void
    {
        Schema::create('forecasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->decimal('probability', 5, 4);         // 0.0000 - 1.0000 risk probability
            $table->boolean('is_at_risk')->default(false);
            $table->json('feature_contributions')->nullable(); // Feature weights/importance
            $table->json('input_features')->nullable();        // Raw features sent to model
            $table->text('recommendation')->nullable();        // AI-generated recommendation
            $table->string('model_version', 30)->default('1.0');
            $table->timestamps();

            $table->unique(['student_id', 'subject_id', 'semester_id']);
            $table->index(['student_id', 'subject_id', 'semester_id'], 'forecast_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forecasts');
    }
};
