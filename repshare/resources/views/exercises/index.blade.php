@extends('layouts.app')

@section('title', 'Exercises | RepShare')

@section('content')
    <div class="container">
        <h1 class="mb-4">Exercises</h1>

        <form method="GET" action="{{ route('exercise.index') }}" class="mb-4">

            <div class="row align-items-end">

                <div class="col-md-5 mb-3">
                    <label for="search">Search Exercises</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Search by exercise name..."
                        value="{{ request('search') }}"
                    >
                </div>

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

                <div class="col-md-3 mb-3">
                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                    <a href="{{ route('exercise.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>

        </form>

        <div class="row">
            @forelse ($exercises as $exercise)
                <div class="col-md-6 col-lg-4 mb-4">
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