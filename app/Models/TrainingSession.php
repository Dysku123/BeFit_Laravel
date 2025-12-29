<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $fillable = ['date', 'user_id'];

    public function trainingExercises()
    {
        return $this->hasMany(TrainingExercise::class);
    }
    public function getTotalVolume()
    {
        $total = 0;

        foreach ($this->trainingExercises as $exercise) {
            $currentWeight = $exercise->weight ?? 0;

            $total += $exercise->reps * $currentWeight;
        }

        return $total;
    }
}
