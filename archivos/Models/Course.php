<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'teacher_id',
        'code',
        'duration_hours',
        'status',
        'price',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }


    
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

   
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'course_id', 'user_id')
                    ->withPivot('status', 'start_date', 'end_date')
                    ->withTimestamps();
    }
}
