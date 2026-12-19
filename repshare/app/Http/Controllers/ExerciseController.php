<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\MuscleGroup;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index(){
        $exercises = Exercise::with('muscleGroup')
            ->orderBy('muscle_group_id')
            ->paginate(10);

        return view('exercises.index', compact('exercises'));
    }

    public function showCreateExercise(){
        $muscleGroups = MuscleGroup::orderBy('name')->get();

        return view('exercises.create', compact('muscleGroups'));
    }

    public function createExercise(Request $request){
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'muscle_group_id' => ['required', 'integer', 'exists:muscle_groups,id'],
            'description' => ['nullable', 'string', 'max:255'],
            'equipment' => ['nullable', 'string', 'max:255'],
        ]);

        Exercise::create($validated);

        return redirect('/exercises/admin')
            ->with('success', 'Exercise created successfully!');;
    }

    public function showEditExercise(int $id){
        $exercise = Exercise::findOrFail($id);
        $muscleGroups = MuscleGroup::orderBy('name')->get();
        
        return view('exercises.edit', compact('exercise', 'muscleGroups'));
    }

    public function editExercise(Request $request, int $id){
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'muscle_group_id' => ['required', 'integer', 'exists:muscle_groups,id'],
            'description' => ['nullable', 'string', 'max:255'],
            'equipment' => ['nullable', 'string', 'max:255'],
        ]);

        $exercise = Exercise::findOrFail($id);

        $exercise->update($validated);

        return redirect('/exercises/admin')
            ->with('success', 'Exercise "' . $validated['name'] .'" updated successfully!');;
    }

    public function manageExercises(){
        $exercises = Exercise::with('muscleGroup')
            ->orderBy('muscle_group_id')
            ->paginate(10);

        return view('exercises.admin', compact('exercises'));
    }

    public function deleteExercise(int $id){
        $exercise = Exercise::findOrFail($id);

        $exercise->delete();

        return redirect('/exercises/admin')
            ->with('success', $exercise->name . ' deleted successfully!');
    }
}
