<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExerciseType;
use App\Models\TrainingExercise;
use Illuminate\Support\Facades\Auth;

class StatisticsController extends Controller
{
    public function index()
    {

        $stats = ExerciseType::withCount(['trainingExercises' => function ($query) {
            $query->whereHas('trainingSession', function ($subQuery) {
                $subQuery->where('user_id', Auth::id())
                         ->where('date', '>=', now()->subWeeks(4));
            });
        }])->get();

        return view('stats.index', ['stats' => $stats]);
    }
}
