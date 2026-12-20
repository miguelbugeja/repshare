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
                <div class="col-md-6 col-lg-4 mb-4">
                    <x-card title="{{ $workout->name }}">

                        <p>
                            <strong>Created by </strong>
                            {{ $workout->user->username }}.
                        </p>

                        <p>
                            <strong>Description:</strong>
                            {{ $workout->description ?? 'Not provided' }}
                        </p>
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