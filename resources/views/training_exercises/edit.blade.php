@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title mb-4">Edycja serii</h2>
                    <p class="text-muted">Popraw swoje wyniki dla tego ćwiczenia.</p>

                    <form action="{{ route('training-exercises.update', $exercise->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Ćwiczenie:</label>
                            <select name="exercise_type_id" class="form-select" required>
                                @foreach($exerciseTypes as $type)
                                    <option value="{{ $type->id }}"
                                        {{ $exercise->exercise_type_id == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Powtórzenia:</label>
                            <input type="number" name="reps" class="form-control" required value="{{ $exercise->reps }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ciężar (kg):</label>
                            <input type="number" step="0.5" name="weight" class="form-control" value="{{ $exercise->weight }}">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
                            <a href="{{ route('training-sessions.show', $exercise->training_session_id) }}" class="btn btn-outline-secondary">Anuluj</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
