@extends('layouts.app')

@section('title', 'Manage Exercises | RepShare')

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">

             @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif

                <x-card title="Manage Exercises">

                    <div class="d-flex justify-content-center mb-3">
                        <a href="{{ route('exercise.create.show') }}" class="btn btn-success w-100">
                            <i class="bi bi-plus-circle"></i> Create Exercise
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">

                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Exercise Name</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($exercises as $exercise)
                                    <tr>
                                        <td>{{ $exercise->id }}</td>
                                        <td>{{ $exercise->name }}</td>

                                        <td class="text-center">
                                            <a href="{{ route('exercise.edit.show', $exercise->id) }}"
                                                class="btn btn-primary btn-sm">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="{{ route('exercise.delete', $exercise->id) }}"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this exercise?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            No exercises found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    {{ $exercises->links() }}

                </x-card>

            </div>
        </div>
    </div>

@endsection