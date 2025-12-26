<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'biography',
        'status', 
    ];

    
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
    
    
    public function evaluations()
    {
        return $this->hasManyThrough(
            Evaluation::class, 
            Course::class, 
            'teacher_id', 
            'course_id',  
            'id',         
            'id'          
        );
    }
}