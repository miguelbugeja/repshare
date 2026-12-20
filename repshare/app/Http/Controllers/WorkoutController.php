<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;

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

        $workouts = $query->orderBy('name')->paginate(9);

        // Preserve search when navigating between pages
        $workouts->appends($request->query());

        return view('workouts.index', compact('workouts'));
    }

    public function myWorkouts(){
        $user_workouts = Workout::where('user_id', auth()->id())
            ->orderBy('created_at')
            ->paginate(9);

        return view('workouts.myworkouts', compact('user_workouts'));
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

        $workout = Workout::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect('/workouts/my')
            ->with('success', 'Workout created successfully!');
    }
}
