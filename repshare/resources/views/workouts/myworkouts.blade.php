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
                <div class="col-md-6 col-lg-4 mb-4">
                    <x-card title="{{ $workout->name }} ({{ $workout->is_public ? 'Public' : 'Private' }})">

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

        {{ $user_workouts->links() }}
    </div>

@endsection