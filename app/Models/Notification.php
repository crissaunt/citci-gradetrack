<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'message', 'type', 'link', 'is_read', 'read_at'];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /** Get icon class based on type */
    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'warning' => 'fas fa-exclamation-triangle',
            'danger' => 'fas fa-exclamation-circle',
            'success' => 'fas fa-check-circle',
            default => 'fas fa-info-circle',
        };
    }
}
