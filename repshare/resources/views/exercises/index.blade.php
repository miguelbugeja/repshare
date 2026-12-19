@extends('layouts.app')

@section('title', 'Exercises | RepShare')

@section('content')
    <div class="container">
        <h1 class="mb-4">Exercises</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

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