<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home Page
    Route::get('/', function () {
        return view('home');
    });

// Unauthenticated Routes
Route::middleware('guest')->group(function(){

    // Register Page
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');


    // Register User
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.user');

    // Login Page
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    
    // Login User
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.user');
});

// Authenticated Routes
Route::middleware('auth')->group(function(){

    // Log out User
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout.user');

    // Profile Page
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    // Edit Profile Page
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Update Profile
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Change Password Page
    Route::get('/profile/change-password', [ProfileController::class, 'showChangePassword'])
        ->name('profile.password.edit');

    // Change Password
    Route::put('/profile/change-password', [ProfileController::class, 'changePassword'])
        ->name('profile.password.update');

    // Exercises Index Page
    Route::get('/exercises', [ExerciseController::class, 'index'])
        ->name('exercise.index');

    // Workouts Index Page
    Route::get('/workouts', [WorkoutController::class, 'index'])
        ->name('workouts.index');

    // Create Workout Page
    Route::get('workouts/create', [WorkoutController::class, 'showCreateWorkout'])
        ->name('workouts.create.show');

    // Create Workout
    Route::post('workouts/create', [WorkoutController::class, 'createWorkout'])
        ->name('workouts.create');

    // User Workouts Page
    Route::get('/workouts/my', [WorkoutController::class, 'myWorkouts'])
        ->name('workouts.my');

    // Edit Workout Page
    Route::get('/workouts/{id}/edit', [WorkoutController::class, 'showEditWorkout'])
        ->name('workouts.edit.show');

    // Edit Workout
    Route::put('/workouts/{id}/edit', [WorkoutController::class, 'editWorkout'])
        ->name('workouts.edit');

    // Delete Workout
    Route::delete('/workouts/{id}/delete', [WorkoutController:: class, 'deleteWorkout'])
        ->name('workouts.delete');

    // Add Exercise to Workout
    Route::post('/workouts/{id}/exercises', [WorkoutController::class, 'addExercise'])
        ->name('workouts.exercises.add');

    // Update Exercise Sets, Reps, and Position
    Route::put('/workouts/{id}/exercises/{exerciseId}', [WorkoutController::class, 'editExercise'])
        ->name('workouts.exercises.edit');

    // Remove Exercise from Workout
    Route::delete('/workouts/{id}/exercises/{exerciseId}', [WorkoutController::class, 'removeExercise'])
        ->name('workouts.exercises.remove');

    // Workout Details Page
    Route::get('/workouts/{id}/details', [WorkoutController::class, 'showDetails'])
        ->name('workouts.details');

    // Favourite Workout
    Route::post('/workouts/{id}/favourite', [WorkoutController::class, 'favourite'])
        ->name('workouts.favourite');

    // Unfavourite Workout
    Route::delete('/workouts/{id}/favourite', [WorkoutController::class, 'unfavourite'])
        ->name('workouts.unfavourite');
});

Route::middleware(['auth', 'admin'])->group(function() {
    // Admin Exercises Page
    Route::get('/exercises/admin', [ExerciseController::class, 'manageExercises'])
        ->name('exercise.admin');

    // Create Exercise Page
    Route::get('/exercises/create', [ExerciseController::class, 'showCreateExercise'])
        ->name('exercise.create.show');

    // Create Exercise
    Route::post('/exercises/create', [ExerciseController::class, 'createExercise'])
        ->name('exercise.create');

    // Edit Exercise Page
    Route::get('exercises/{id}/edit', [ExerciseController::class, 'showEditExercise'])
        ->name('exercise.edit.show');

    // Edit Exercise
    Route::put('exercises/{id}/edit', [ExerciseController::class, 'editExercise'])
        ->name('exercise.edit');

    // Delete Exercise
    Route::delete('exercise/{id}/delete', [ExerciseController::class, 'deleteExercise'])
        ->name('exercise.delete');
});