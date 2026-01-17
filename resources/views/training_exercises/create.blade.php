@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title mb-4">Dodaj serię</h2>
                    <p class="text-muted">Trening z dnia: <strong>{{ $trainingSession->date }}</strong></p>

                    <form action="{{ route('training-sessions.exercises.store', $trainingSession->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Wybierz ćwiczenie:</label>
                            <select name="exercise_type_id" class="form-select" required autofocus>
                                @foreach($exerciseTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Powtórzenia:</label>
                                <input type="number" name="reps" class="form-control" placeholder="np. 12" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ciężar (kg):</label>
                                <input type="number" step="0.5" name="weight" class="form-control" placeholder="opcjonalnie">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Dodaj do treningu</button>
                            <a href="{{ route('training-sessions.show', $trainingSession->id) }}" class="btn btn-outline-secondary">Anuluj</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
