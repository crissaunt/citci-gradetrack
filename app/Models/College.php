<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Departments / programs belonging to this college.
     */
    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    /**
     * Deans assigned to this college.
     */
    public function deans()
    {
        return $this->hasMany(User::class, 'college_id')->where('role', 'dean');
    }

    /**
     * Active dean of the college.
     */
    public function activeDean()
    {
        return $this->hasOne(User::class, 'college_id')
            ->where('role', 'dean')
            ->where('is_active', true);
    }

    /**
     * Scope for active colleges.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
