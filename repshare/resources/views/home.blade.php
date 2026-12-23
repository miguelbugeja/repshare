
@extends('layouts.app')

@section('title', 'Home | RepShare')

@section('content')

    <div class="container py-5">
        <div class="text-center py-5">
            <h1 class="display-4 fw-bold">Your Workouts. Your Progress.</h1>

            <p class="lead mt-3">
                Discover workouts, create your own routines and share
                your fitness journey with the RepShare community.
            </p>

            <div class="mt-4">
                <a href="{{ route('workouts.index') }}" class="btn btn-primary btn-lg mt-2">
                    Explore Workouts
                </a>

                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg ms-2 mt-2">
                        Get Started
                    </a>
                @else
                    <a href="{{ route('workouts.create.show') }}" class="btn btn-outline-secondary btn-lg ms-2 mt-2">
                        Create Workout
                    </a>
                @endguest
            </div>
        </div>

        <hr class="my-5">

        <div class="text-center mb-5">
            <h2>Everything You Need to Train</h2>
            <p class="text-muted">
                Simple tools to help you organise and discover workouts.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Discover Workouts</h5>
                        <p class="card-text">
                            Browse workouts shared by other members
                            and find inspiration for your next session.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Create Your Own</h5>
                        <p class="card-text">
                            Build personalised workouts by selecting
                            exercises and organising your training routines.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Save Your Favourites</h5>
                        <p class="card-text">
                            Keep track of workouts you enjoy and
                            easily access them whenever you need.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <hr class="my-5">

        <div class="text-center py-4">
            <h2>Ready to Get Started?</h2>
            <p class="text-muted">
                Join RepShare and start building your workout library.
            </p>

            @guest
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Create an Account
                </a>
            @else
                <a href="{{ route('workouts.index') }}" class="btn btn-primary">
                    Browse Workouts
                </a>
            @endguest
        </div>

    </div>

@endsection