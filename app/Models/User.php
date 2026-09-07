<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'student_id', 'employee_id', 'phone',
        'college_id', 'department_id', 'avatar', 'is_active',
        'year_level',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ── Role Helpers ──────────────────────────────────────────────
    public function isSystemAdmin(): bool
    {
        return $this->role === 'system_admin' || $this->role === 'admin';
    }

    public function isAdmin(): bool
    {
        return $this->isSystemAdmin();
    }

    public function isDean(): bool
    {
        return $this->role === 'dean';
    }

    public function isDepartmentHead(): bool
    {
        return $this->role === 'department_head';
    }

    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function getRoleDisplayNameAttribute(): string
    {
        return match ($this->role) {
            'system_admin', 'admin' => 'System Administrator',
            'dean' => 'Dean' . ($this->college ? ' (' . $this->college->code . ')' : ''),
            'department_head' => 'Department Head' . ($this->department ? ' (' . $this->department->code . ')' : ''),
            'instructor' => 'Instructor',
            'student' => 'Student',
            default => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }

    /**
     * Check if user has permission to access/manage a department.
     */
    public function canAccessDepartment(?int $departmentId): bool
    {
        if (!$departmentId) return false;
        if ($this->isSystemAdmin()) return true;
        if ($this->isDean()) {
            return $this->college && $this->college->departments()->where('id', $departmentId)->exists();
        }
        if ($this->isDepartmentHead()) {
            return $this->department_id === $departmentId;
        }
        return false;
    }

    // ── Relationships ─────────────────────────────────────────────
    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /** Subjects taught (instructors) */
    public function taughtSubjects()
    {
        return $this->hasMany(Subject::class, 'instructor_id');
    }

    /** Enrollments (students) */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    /** Enrolled subjects (students) */
    public function enrolledSubjects()
    {
        return $this->belongsToMany(Subject::class, 'enrollments', 'student_id', 'subject_id')
                    ->withPivot('semester_id', 'status')
                    ->withTimestamps();
    }

    /** Grades */
    public function grades()
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    /** Grade summaries */
    public function gradeSummaries()
    {
        return $this->hasMany(GradeSummary::class, 'student_id');
    }

    /** Forecasts */
    public function forecasts()
    {
        return $this->hasMany(Forecast::class, 'student_id');
    }

    /** Notifications */
    public function userNotifications()
    {
        return $this->hasMany(Notification::class);
    }

    /** Unread notifications count */
    public function unreadNotificationsCount(): int
    {
        return $this->userNotifications()->where('is_read', false)->count();
    }

    // ── Scopes ────────────────────────────────────────────────────
    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }

    public function scopeInstructors($query)
    {
        return $query->where('role', 'instructor');
    }

    public function scopeDepartmentHeads($query)
    {
        return $query->where('role', 'department_head');
    }

    public function scopeDeans($query)
    {
        return $query->where('role', 'dean');
    }

    public function scopeSystemAdmins($query)
    {
        return $query->whereIn('role', ['system_admin', 'admin']);
    }

    public function scopeAdmins($query)
    {
        return $this->scopeSystemAdmins($query);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
