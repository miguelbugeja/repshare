<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutExercise;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkoutController extends Controller
{
    public function index(Request $request){
        $query = Workout::with('user')
            ->where([
                ['is_public', true],
                ['user_id', '!=', auth()->id()]
            ]);

        // Search workouts by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $workouts = $query
            ->withCount('favouritedBy')
            ->orderByDesc('favourited_by_count')
            ->orderBy('name')
            ->paginate(9);

        // Preserve search when navigating between pages
        $workouts->appends($request->query());

        return view('workouts.index', compact('workouts'));
    }

    public function myWorkouts(){
        $user_workouts = Workout::where('user_id', auth()->id())
            ->orderBy('created_at')
            ->paginate(9, ['*'], 'user_page');

        $favourited_workouts = auth()->user()
            ->favouriteWorkouts()
            ->withCount('favouritedBy')
            ->orderByDesc('favourited_by_count')
            ->orderBy('name')
            ->paginate(9, ['*'], 'favourites_page');

        return view('workouts.myworkouts', compact('user_workouts', 'favourited_workouts'));
    }

    public function showCreateWorkout(){
        return view('workouts.create');
    }

    public function createWorkout(Request $request){
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        Workout::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect('/workouts/my')
            ->with('success', 'Workout created successfully!');
    }

    public function showEditWorkout(int $id){
        $workout = Workout::where('user_id', auth()->id())
            ->with([
                'workoutExercises' => function ($query) {
                    $query->orderBy('position');
                },
                'workoutExercises.exercise'
            ])
            ->findOrFail($id);

        $exercises = Exercise::orderBy('name')->get();

        return view('workouts.edit', compact('workout', 'exercises'));
    }

    public function editWorkout(int $id, Request $request){
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $workout = Workout::where('user_id', auth()->id())
            ->findOrFail($id);

        $workout->update([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect('/workouts/my')
            ->with('success', 'Workout "' . $validated['name'] .'" updated successfully!');;
    }

    public function deleteWorkout(int $id){
        $workout = Workout::where('user_id', auth()->id())
            ->findOrFail($id);

        $workout->delete();

        return redirect('/workouts/my')
            ->with('success', $workout->name . ' deleted successfully!');
    }

    public function addExercise(int $id, Request $request){
        $workout = Workout::where('user_id', auth()->id())
            ->findOrFail($id);

        $validated = $request->validate([
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'sets' => ['required', 'integer', 'min:1'],
            'reps' => ['required', 'integer', 'min:1'],
            'position' => ['required', 'integer', 'min:1', Rule::unique('workout_exercises', 'position')->where('workout_id', $workout->id)],
        ]);

        $alreadyExists = WorkoutExercise::where('workout_id', $workout->id)
            ->where('exercise_id', $validated['exercise_id'])
            ->exists();

        if ($alreadyExists) {
            return back()->with('error', 'This exercise is already in your workout.');
        }

        WorkoutExercise::create([
            'workout_id' => $workout->id,
            ...$validated,
        ]);

        return back()->with('success', 'Exercise added successfully!');
    }

    public function editExercise(int $id, int $exerciseId, Request $request){
        $workout = Workout::where('user_id', auth()->id())
            ->findOrFail($id);

        $workoutExercise = WorkoutExercise::where('workout_id', $workout->id)
            ->where('exercise_id', $exerciseId)
            ->firstOrFail();

        $validated = $request->validate([
            'sets' => ['required', 'integer', 'min:1'],
            'reps' => ['required', 'integer', 'min:1'],
            'position' => ['required', 'integer', 'min:1', Rule::unique('workout_exercises', 'position')->where('workout_id', $workout->id)->ignore($workoutExercise->id)],
        ]);

        $workoutExercise->update($validated);

        return back()->with('success', 'Exercise updated successfully!');
    }

    public function removeExercise(int $id, int $exerciseId){
        $workout = Workout::where('user_id', auth()->id())
            ->findOrFail($id);

        $workoutExercise = WorkoutExercise::where('workout_id', $workout->id)
            ->where('exercise_id', $exerciseId)
            ->firstOrFail();

         $workoutExercise->delete();

        return back()->with('success', 'Exercise removed successfully!');
    }

    public function showDetails(int $id){
        $workout = Workout::with('user')
            ->with([
                'workoutExercises' => function ($query) {
                    $query->orderBy('position');
                },
                'workoutExercises.exercise'
            ])
            ->withCount('favouritedBy')
            ->where(function ($query) {
                $query->where('is_public', true)
                    ->orWhere('user_id', auth()->id());
            })
            ->findOrFail($id);

        return view('workouts.details', compact('workout'));
    }

    public function favourite(int $id)
    {
        $workout = Workout::where('is_public', true)
            ->where('user_id', '!=', auth()->id())
            ->findOrFail($id);

        $alreadyFavourited = auth()->user()
            ->favouriteWorkouts()
            ->where('workout_id', $workout->id)
            ->exists();

        if ($alreadyFavourited) {
            return back()->with('success', 'Workout is already in your favourites!');
        }

        auth()->user()->favouriteWorkouts()
            ->attach($workout->id);

        return back()->with('success', 'Workout added to favourites!');
    }

    public function unfavourite(int $id){
        $workout = Workout::findOrFail($id);

        auth()->user()->favouriteWorkouts()->detach($workout->id);

        return back()->with('success', 'Workout removed from favourites!');
    }
}
