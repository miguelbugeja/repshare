<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    public function index(Request $request){
        $query = Workout::with('user')
            ->where('is_public', true);

        // Search workouts by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $workouts = $query->orderBy('name')->paginate(10);

        // Preserve search when navigating between pages
        $workouts->appends($request->query());

        return view('workouts.index', compact('workouts'));
    }

    public function myWorkouts(){
        
    }
}
