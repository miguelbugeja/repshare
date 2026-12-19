<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\MuscleGroup;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index(Request $request)
    {
        $query = Exercise::with('muscleGroup');

        // Search exercises by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter exercises by muscle group
        if ($request->filled('muscle_group_id')) {
            $query->where('muscle_group_id', $request->muscle_group_id);
        }

        $exercises = $query->orderBy('name')->paginate(10);

        $muscleGroups = MuscleGroup::orderBy('name')->get();

        // Preserve filters when navigating between pages
        $exercises->appends($request->query());

        return view('exercises.index', compact('exercises', 'muscleGroups'));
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
            ->orderBy('id')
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
