@extends ('layouts.app')

@section('title', 'Add Workout | RepShare')

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <x-card title="Create a Workout">

                    <form method="POST" action="{{ route('workouts.create') }}">
                        @csrf

                        <div class="form-group">
                            <label for="name">Workout Name</label>
                            <input type="text" name="name" id="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                rows="4"
                                placeholder="Describe the workout..."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="is_public">Workout Visibility</label>
                            <div class="custom-control custom-switch">
                                <input
                                    type="checkbox"
                                    name="is_public"
                                    id="is_public"
                                    class="custom-control-input"
                                    value="1"
                                    {{ old('is_public') ? 'checked' : '' }}
                                >
                                <label class="custom-control-label" for="is_public">Make workout public</label>
                            </div>
                            
                            @error('is_public')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            Create
                        </button>

                    </form>

                </x-card>
            </div>
        </div>
    </div>

@endsection