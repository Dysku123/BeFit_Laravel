<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ExerciseType;
use App\Models\TrainingExercise;

class TrainingSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $trainingSessions = TrainingSession::where('user_id', Auth::id())
                                           ->orderBy('date', 'desc')
                                           ->get();
        return view('training_sessions.index', ['trainingSessions' => $trainingSessions]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('training_sessions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'date'=>'required|date',
        ]);

        $validated['user_id'] = Auth::id();

        TrainingSession::create($validated);
        return redirect()->route('training-sessions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $trainingSession = TrainingSession::where('user_id', Auth::id())->findOrFail($id);

        $exerciseTypes = ExerciseType::all();

        return view('training_sessions.show', [
            'trainingsession' => $trainingSession,
            'exerciseTypes'   => $exerciseTypes,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $trainingSession = TrainingSession::where('user_id', Auth::id())->findOrFail($id);
        return view('training_sessions.edit',['trainingsession'=>$trainingSession]);
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, $id)
    {

        $validated = $request->validate([
           'date'=>'required|date',
        ]);

        $trainingSession = TrainingSession::where('user_id', Auth::id())->findOrFail($id);
        $trainingSession->update($validated);

        return redirect()->route('training-sessions.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $trainingSession = TrainingSession::where('user_id', Auth::id())->findOrFail($id);

        $trainingSession->delete();

        return redirect()->route('training_sessions.index');
    }

     public function storeExercise(Request $request, $id)
    {
        $validated = $request->validate([
            'exercise_type_id' => 'required|exists:exercise_types,id',
            'reps' => 'required|integer|min:1',
            'weight' => 'nullable|numeric|min:0',
        ]);

        $trainingSession = TrainingSession::where('user_id', Auth::id())->findOrFail($id);

        $trainingSession->trainingExercises()->create($validated);

        return redirect()->route('training-sessions.show', $id);
    }

    public function destroyExercise($id)
    {
        $exercise = TrainingExercise::findOrFail($id);

        if ($exercise->trainingSession->user_id !== Auth::id()) {
            abort(403, 'To nie jest Twój trening!');
        }

        $exercise->delete();

        return back();
    }

    public function editExercise($id)
    {
        $exercise = TrainingExercise::findOrFail($id);

        if ($exercise->trainingSession->user_id !== Auth::id()) {
            abort(403, 'Nie możesz edytować cudzego treningu!');
        }

        $exerciseTypes = ExerciseType::all();

        return view('training_exercises.edit', [
            'exercise' => $exercise,
            'exerciseTypes' => $exerciseTypes
        ]);
    }

    public function updateExercise(Request $request, $id)
    {
        $validated = $request->validate([
            'exercise_type_id' => 'required|exists:exercise_types,id',
            'reps' => 'required|integer|min:1',
            'weight' => 'nullable|numeric|min:0',
        ]);

        $exercise = TrainingExercise::findOrFail($id);

        if ($exercise->trainingSession->user_id !== Auth::id()) {
            abort(403, 'Nie możesz edytować cudzego treningu!');
        }

        $exercise->update($validated);

        return redirect()->route('training-sessions.show', $exercise->training_session_id);
    }

    public function createExercise($training_session_id)
    {
        $trainingSession = TrainingSession::where('user_id', Auth::id())->findOrFail($training_session_id);
        $exerciseTypes = ExerciseType::all();

        return view('training_exercises.create', [
            'trainingSession' => $trainingSession,
            'exerciseTypes' => $exerciseTypes
        ]);
    }
}
