<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationResult extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'evaluation_id',
        'metric_id',
        'score',
    ];

  
    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }

    
    public function metric()
    {
        return $this->belongsTo(Metric::class);
    }
}
