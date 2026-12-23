@extends('layouts.app')

@section('title', 'Edit Workout | RepShare')

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following errors:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <x-card title="Edit Workout - {{ $workout->name }}">

                    <form method="POST" action="{{ route('workouts.edit', $workout->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Name</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name', $workout->name) }}"
                                required
                            >
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                rows="4"
                                placeholder="Describe the workout..."
                            >{{ old('description', $workout->description) }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="is_public">Workout Visibility</label>
                            <div class="custom-control custom-switch">
                                <input
                                    type="checkbox"
                                    name="is_public"
                                    id="is_public"
                                    class="custom-control-input"
                                    value="1"
                                    {{ old('is_public', $workout->is_public) ? 'checked' : '' }}
                                >
                                <label class="custom-control-label" for="is_public">Make workout public</label>
                            </div>
                            
                            @error('is_public')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>

                        <a href="{{ route('workouts.my') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </form>

                    <hr>

                    <form action="{{ route('workouts.delete', $workout->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger w-100"
                                onclick="return confirm('Are you sure you want to delete this workout?')">
                            Delete
                        </button>
                    </form>

                </x-card>

                <hr>

                <h4 class="mb-3">Workout Exercises</h4>

                @forelse ($workout->workoutExercises as $workoutExercise)

                    <div class="card mb-3">
                        <div class="card-body">

                            <h5>{{ $workoutExercise->exercise->name }}</h5>

                            <form method="POST"
                                action="{{ route('workouts.exercises.edit', [$workout->id, $workoutExercise->exercise_id]) }}">

                                @csrf
                                @method('PUT')

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Sets</label>

                                            <input
                                                type="number"
                                                name="sets"
                                                class="form-control"
                                                value="{{ $workoutExercise->sets }}"
                                                required
                                                min="1"
                                            >
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Reps</label>

                                            <input
                                                type="number"
                                                name="reps"
                                                class="form-control"
                                                value="{{ $workoutExercise->reps }}"
                                                required
                                                min="1"
                                            >
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Position</label>

                                            <input
                                                type="number"
                                                name="position"
                                                class="form-control"
                                                value="{{ $workoutExercise->position }}"
                                                required
                                                min="1"
                                            >
                                        </div>
                                    </div>

                                </div>

    
                                <button type="submit" class="btn btn-primary btn-sm mt-3 w-100">
                                    Update Exercise
                                </button>

                            </form>

                            <form method="POST"
                                action="{{ route('workouts.exercises.remove', [$workout->id, $workoutExercise->exercise_id]) }}"
                                class="mt-2">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm w-100"
                                        onclick="return confirm('Remove this exercise from the workout?')">
                                    Remove Exercise
                                </button>

                            </form>

                        </div>
                    </div>

                @empty

                    <p>No exercises have been added to this workout yet.</p>

                @endforelse

                <hr>

                <h4 class="mb-3">Add Exercise</h4>

                <form method="POST" action="{{ route('workouts.exercises.add', $workout->id) }}">

                    @csrf

                    <div class="form-group">
                        <label for="exercise_id">Exercise</label>

                        <select name="exercise_id" id="exercise_id" class="form-control" required>
                            <option value="">Select an exercise</option>

                            @foreach ($exercises as $exercise)
                                <option value="{{ $exercise->id }}"
                                    {{ old('exercise_id') == $exercise->id ? 'selected' : '' }}>
                                    {{ $exercise->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="sets">Sets</label>
                                <input type="number" name="sets" id="sets"
                                    class="form-control"
                                    value="{{ old('sets', 3) }}"
                                    required min="1">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="reps">Reps</label>
                                <input type="number" name="reps" id="reps"
                                    class="form-control"
                                    value="{{ old('reps', 10) }}"
                                    required min="1">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="position">Position</label>
                                <input type="number" name="position" id="position"
                                    class="form-control"
                                    value="{{ old('position', ($workout->workoutExercises->max('position') ?? 0) + 1) }}"
                                    required min="1">
                            </div>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success">
                        Add Exercise
                    </button>

                </form>

            </div>
        </div>
    </div>

@endsection