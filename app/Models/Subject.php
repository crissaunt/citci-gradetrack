<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    // ── Status constants ──────────────────────────────────────────────────────
    const STATUS_DRAFT            = 'draft';
    const STATUS_PENDING          = 'pending_approval';
    const STATUS_APPROVED         = 'approved';
    const STATUS_RETURNED         = 'returned_for_revision';
    const STATUS_REJECTED         = 'rejected';

    const STATUSES = [
        self::STATUS_DRAFT    => 'Draft',
        self::STATUS_PENDING  => 'Pending Approval',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_RETURNED => 'Returned for Revision',
        self::STATUS_REJECTED => 'Rejected',
    ];

    protected $fillable = [
        'code', 'name', 'description', 'units',
        'instructor_id', 'department_id', 'semester_id', 'is_active',
        'status', 'rejection_reason', 'created_by', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'units'       => 'decimal:1',
            'is_active'   => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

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

    /** User who originally created/proposed the subject */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Dean who approved the subject */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ── Query Scopes ──────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePendingApproval($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeReturnedForRevision($query)
    {
        return $query->where('status', self::STATUS_RETURNED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeForDepartment($query, int $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    // ── Status Helpers ────────────────────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isReturned(): bool
    {
        return $this->status === self::STATUS_RETURNED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    /** CSS badge class for the current status */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            self::STATUS_APPROVED => 'badge-success',
            self::STATUS_PENDING  => 'badge-warning',
            self::STATUS_RETURNED => 'badge-info',
            self::STATUS_REJECTED => 'badge-danger',
            default               => 'badge-muted',
        };
    }

    /** Human-readable display label */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /** Full label: "CS101 - Introduction to Computing" */
    public function getFullNameAttribute(): string
    {
        return "{$this->code} - {$this->name}";
    }
}
