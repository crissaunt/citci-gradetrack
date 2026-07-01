<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'school_year', 'start_date', 'end_date', 'is_current'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->name} - S.Y. {$this->school_year}";
    }

    /** Ensure only one semester is marked as current */
    public static function setCurrent(int $id): void
    {
        static::query()->update(['is_current' => false]);
        static::where('id', $id)->update(['is_current' => true]);
    }

    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }
}
