<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExerciseType;

class ExerciseTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exerciseTypes = ExerciseType::all();
        return view('exercise_types.index', ['exerciseTypes' => $exerciseTypes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('exercise_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required|string|min:3|max:255|unique:exercise_types',
        ]);

        ExerciseType::create($validated);
        return redirect()->route('exercise-types.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $exerciseType = ExerciseType::findOrFail($id);
        return view('exercise_types.edit',['exerciseType'=>$exerciseType]);
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255|unique:exercise_types,name,' . $id,
        ]);

        $exerciseType = ExerciseType::findOrFail($id);
        $exerciseType->update($validated);

        return redirect()->route('exercise-types.index');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
    {
        $exerciseType = ExerciseType::findOrFail($id);

        $exerciseType->delete();

        return redirect()->route('exercise-types.index');
    }
}
