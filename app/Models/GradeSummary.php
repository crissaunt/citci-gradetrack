<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'subject_id', 'semester_id', 'quarter',
        'weighted_average', 'final_grade', 'grade_equivalent', 'is_passing',
    ];

    protected function casts(): array
    {
        return [
            'weighted_average' => 'decimal:2',
            'final_grade' => 'decimal:2',
            'quarter' => 'integer',
            'is_passing' => 'boolean',
        ];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}
