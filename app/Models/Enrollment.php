<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    public const STATUSES = ['active', 'pending', 'completed', 'inactive'];

    protected $fillable = [
        'student_id',
        'course_id',
        'status',
    ];

    protected $attributes = [
        'status' => 'active',
    ];

    public function statusLabel(): string
    {
        return ucfirst($this->status ?? 'active');
    }

    public function statusBadgeClass(): string
    {
        return 'badge-'.($this->status ?? 'active');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
