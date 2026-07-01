<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forecast extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'subject_id', 'semester_id', 'quarter',
        'probability', 'is_at_risk', 'feature_contributions',
        'input_features', 'model_version', 'recommendation',
    ];

    protected function casts(): array
    {
        return [
            'quarter' => 'integer',
            'probability' => 'decimal:4',
            'is_at_risk' => 'boolean',
            'feature_contributions' => 'array',
            'input_features' => 'array',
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

    /** Get risk level label */
    public function getRiskLevelAttribute(): string
    {
        if ($this->probability >= 0.85) return 'Critical';
        if ($this->probability >= 0.70) return 'High';
        if ($this->probability >= 0.50) return 'Moderate';
        return 'Low';
    }

    /** Get risk color for UI */
    public function getRiskColorAttribute(): string
    {
        if ($this->probability >= 0.85) return 'red';
        if ($this->probability >= 0.70) return 'orange';
        if ($this->probability >= 0.50) return 'yellow';
        return 'green';
    }

    public function scopeAtRisk($query)
    {
        return $query->where('is_at_risk', true);
    }
}
