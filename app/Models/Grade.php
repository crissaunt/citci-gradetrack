<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'assessment_id', 'score', 'remarks'];

    protected function casts(): array
    {
        return ['score' => 'decimal:2'];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }

    /** Score as percentage of total */
    public function getPercentageAttribute(): float
    {
        if (!$this->assessment || $this->assessment->total_score == 0) return 0;
        return round(($this->score / $this->assessment->total_score) * 100, 2);
    }
}
