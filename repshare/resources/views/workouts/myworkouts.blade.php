@extends('layouts.app')

@section('title', 'Workouts | RepShare')

@section('content')

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">My Workouts</h1>
            <a href="{{ route('workouts.create.show') }}" class="btn btn-success">Create Workout</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            @forelse ($user_workouts as $workout)
                <div class="col-md-6 col-lg-4 mb-4 d-flex">
                    <x-card title="{{ $workout->name }} ({{ $workout->is_public ? 'Public' : 'Private' }})" class="w-100">

                        <p>
                            <strong>Description:</strong>
                            {{ $workout->description ?? 'Not provided' }}
                        </p>

                        <div class="mt-auto">

                            <div class="mt-3">
                                <a href="{{ route('workouts.edit.show', $workout->id) }}" class="btn btn-primary btn-sm w-100">
                                    Edit Workout
                                </a>
                            </div>

                            <div class="mt-3">
                                <a href="{{ route('workouts.details', $workout->id) }}" class="btn btn-secondary btn-sm w-100">
                                    View Details
                                </a>
                            </div>

                        </div>
                    </x-card>
                </div>
            @empty
                <div class="col-12">
                    <p>No workouts found.</p>
                </div>
            @endforelse
        </div>

        {{ $user_workouts->links() }}

        <hr class="my-4">

        <h1>Favourited Workouts</h1>

        <div class="row">
            @forelse ($favourited_workouts as $workout)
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

        {{ $favourited_workouts->links() }}
    </div>

@endsection