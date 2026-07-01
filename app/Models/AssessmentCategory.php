<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentCategory extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'name', 'type', 'weight', 'sort_order'];

    protected function casts(): array
    {
        return ['weight' => 'decimal:2'];
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class)->orderBy('sort_order');
    }

    /** Get human-readable type label */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'written_works' => 'Written Works',
            'performance_tasks' => 'Performance Tasks',
            'major_exams' => 'Major Exams',
            default => 'Other',
        };
    }
}
