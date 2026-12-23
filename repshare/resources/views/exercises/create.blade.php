@extends ('layouts.app')

@section('title', 'Add Exercise | RepShare')

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <x-card title="Create an Exercise">

                    <form method="POST" action="{{ route('exercise.create') }}">
                        @csrf

                        <div class="form-group">
                            <label for="name">Exercise Name</label>
                            <input type="text" name="name" id="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="muscle_group_id" class="form-label">
                                Muscle Group
                            </label>

                            <select name="muscle_group_id" id="muscle_group_id" class="form-select" required>
                                <option value="">Select a muscle group</option>

                                @foreach ($muscleGroups as $muscleGroup)
                                    <option value="{{ $muscleGroup->id }}">
                                        {{ $muscleGroup->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                rows="4"
                                placeholder="Describe the exercise..."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="equipment">Equipment</label>
                            <input type="text" name="equipment" id="equipment"
                                class="form-control"
                                value="{{ old('equipment') }}">
                            @error('equipment')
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