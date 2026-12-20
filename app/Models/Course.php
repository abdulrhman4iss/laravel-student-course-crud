<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;
    protected $fillable=[
       "name",
       "description",
       "capacity",
       "start_date",
       "end_date",
       "image"
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'enrollments')
            ->withTimestamps();
    }

    public function seatsLeft(): int
    {
        $enrolled = $this->enrollments_count ?? $this->enrollments()->count();

        return max(0, (int) $this->capacity - (int) $enrolled);
    }

    public function isFull(): bool
    {
        return $this->seatsLeft() === 0;
    }
}
