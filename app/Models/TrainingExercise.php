<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ExerciseType;
use App\Models\TrainingSession;

class TrainingExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_session_id',
        'exercise_type_id',
        'reps',
        'weight'
    ];

    public function exerciseType()
    {
        return $this->belongsTo(ExerciseType::class);
    }

    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }
}
