<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index(){
        $exercises = Exercise::with('muscleGroup')
            ->orderBy('name')
            ->paginate(10);

        return view('exercises.index', compact('exercises'));
    }
}
