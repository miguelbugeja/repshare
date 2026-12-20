@extends('layouts.app')

@section('title', 'Exercises | RepShare')

@section('content')
    <div class="container">
        <h1 class="mb-4">Exercises</h1>

        
        <x-search-filter
            :action="route('exercise.index')"
            :reset-url="route('exercise.index')"
            placeholder="Search by exercise name..."
        >
            <div class="col-md-4 mb-3">
                <label for="muscle_group_id">Muscle Group</label>

                <select name="muscle_group_id" id="muscle_group_id" class="form-control">
                    <option value="">All Muscle Groups</option>

                    @foreach ($muscleGroups as $muscleGroup)
                        <option
                            value="{{ $muscleGroup->id }}"
                            {{ request('muscle_group_id') == $muscleGroup->id ? 'selected' : '' }}
                        >
                            {{ $muscleGroup->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </x-search-filter>


        <div class="row">
            @forelse ($exercises as $exercise)
                <div class="col-md-6 col-lg-4 mb-4 d-flex">
                    <x-card title="{{ $exercise->name }}">
                        <p>
                            <strong>Muscle Group:</strong>
                            {{ $exercise->muscleGroup->name }}
                        </p>

                        <p>
                            <strong>Description:</strong>
                            {{ $exercise->description ?? 'Not provided' }}
                        </p>

                        <p>
                            <strong>Equipment:</strong>
                            {{ $exercise->equipment ?? 'None specified' }}
                        </p>
                    </x-card>
                </div>
            @empty
                <p>No exercises have been added yet.</p>
            @endforelse
        </div>

        {{ $exercises->links() }}
    </div>
@endsection