<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'course_id',
        'comments',
    ];

    /**
     * Una evaluación pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

   
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    
    public function results()
    {
        return $this->hasMany(EvaluationResult::class);
    }
}
