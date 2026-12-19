@extends('layouts.app')

@section('title', 'Workouts | RepShare')

@section('content')

        <div class="container">
        <h1 class="mb-4">Workouts</h1>

        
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
                            <strong>Description:</strong>
                            {{ $workout->description ?? 'Not provided' }}
                        </p>
                    </x-card>
                </div>
            @empty
                <p>No workouts have been added yet.</p>
            @endforelse
        </div>

        {{ $workouts->links() }}
    </div>

@endsection