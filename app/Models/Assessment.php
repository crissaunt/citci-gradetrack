<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'assessment_category_id', 'subject_id', 'name',
        'total_score', 'date_given', 'sort_order', 'quarter',
    ];

    protected function casts(): array
    {
        return [
            'total_score' => 'decimal:2',
            'date_given' => 'date',
            'quarter' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(AssessmentCategory::class, 'assessment_category_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /** Get average score percentage across all students */
    public function getAveragePercentageAttribute(): float
    {
        $avg = $this->grades()->avg('score');
        if (!$avg || $this->total_score == 0) return 0;
        return round(($avg / $this->total_score) * 100, 2);
    }
}
