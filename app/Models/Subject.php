<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'description', 'units',
        'instructor_id', 'department_id', 'semester_id', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'units' => 'decimal:1',
            'is_active' => 'boolean',
        ];
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function enrolledStudents()
    {
        return $this->belongsToMany(User::class, 'enrollments', 'subject_id', 'student_id')
                    ->withPivot('semester_id', 'status')
                    ->withTimestamps();
    }

    public function assessmentCategories()
    {
        return $this->hasMany(AssessmentCategory::class)->orderBy('sort_order');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class)->orderBy('sort_order');
    }

    public function gradeSummaries()
    {
        return $this->hasMany(GradeSummary::class);
    }

    public function forecasts()
    {
        return $this->hasMany(Forecast::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Full label: "CS101 - Introduction to Computing" */
    public function getFullNameAttribute(): string
    {
        return "{$this->code} - {$this->name}";
    }
}
