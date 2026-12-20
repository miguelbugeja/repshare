@extends('layouts.app')

@section('title', 'Workouts | RepShare')

@section('content')

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Workouts</h1>
            <a href="{{ route('workouts.create.show') }}" class="btn btn-success">Create Workout</a>
        </div>

        
        <x-search-filter
            :action="route('workouts.index')"
            :reset-url="route('workouts.index')"
            placeholder="Search by workout name..."
        ></x-search-filter>


        <div class="row">
            @forelse ($workouts as $workout)
                <div class="col-md-6 col-lg-4 mb-4 d-flex">
                    <x-card title="{{ $workout->name }}">

                        <p>
                            <strong>Created by </strong>
                            {{ $workout->user->username }}.
                        </p>

                        <p>
                            <strong>Description:</strong>
                            {{ $workout->description ?? 'Not provided' }}
                        </p>

                        <p>Favourited by
                            {{ $workout->favourited_by_count}}
                            {{ $workout->favourited_by_count == 1 ? 'user' : 'users' }}.
                        </p>

                        <div class="mt-auto">

                            <div class="mt-3">
                                <a href="{{ route('workouts.details', $workout->id) }}" class="btn btn-secondary btn-sm w-100">
                                    View Details
                                </a>
                            </div>

                            @if (auth()->check())
                                @if (auth()->user()->favouriteWorkouts->contains($workout->id))
                                    <form method="POST" action="{{ route('workouts.unfavourite', $workout->id) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger w-100 mt-2">
                                            Remove from Favourites
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('workouts.favourite', $workout->id) }}">
                                        @csrf

                                        <button type="submit" class="btn btn-outline-danger w-100 mt-2">
                                            Add to Favourites
                                        </button>
                                    </form>
                                @endif
                            @endif

                        </div>
                    </x-card>
                </div>
            @empty
                <div class="col-12">
                    <p>No workouts found.</p>
                </div>
            @endforelse
        </div>

        {{ $workouts->links() }}
    </div>

@endsection