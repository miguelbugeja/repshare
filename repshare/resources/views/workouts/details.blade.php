@extends('layouts.app')

@section('title', 'Edit Workout | RepShare')

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <x-card title="Workout Details - {{ $workout->name }}">

                    <p><strong>Created by</strong> {{ $workout->user->username }} - {{ $workout->is_public ? 'Public' : 'Private' }}.</p>

                    <p>Favourited by
                        {{ $workout->favourited_by_count}}
                        {{ $workout->favourited_by_count == 1 ? 'user' : 'users' }}.
                    </p>

                    <p><strong>Description:</strong> {{ $workout->description }}</p>

                    <p><strong>Total Sets:</strong> {{ $workout->workoutExercises->sum('sets') }} Sets.</p>

                    <hr>

                    <p><strong>Exercises:</strong></p>

                    @forelse ($workout->workoutExercises as $workoutExercise)

                        <p><strong>Exercise Name:</strong> {{ $workoutExercise->exercise->name }} ({{ $workoutExercise->exercise->muscleGroup->name }})</p>
                        <p><strong>Sets:</strong> {{ $workoutExercise->sets }} Sets.</p>
                        <p><strong>Reps:</strong> {{ $workoutExercise->reps }} Reps.</p>
                        <p><strong>Required Equipment:</strong> {{ $workoutExercise->exercise->equipment ?? 'None' }}.</p>

                        <hr>

                    @empty

                        <p>No exercises have been added to this workout yet.</p>

                    @endforelse

                </x-card>

            </div>
        </div>
    </div>

@endsection