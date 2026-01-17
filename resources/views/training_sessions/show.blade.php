@extends('layout')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            Trening:
            <span class="text-primary">{{ \Carbon\Carbon::parse($trainingsession->date)->format('Y-m-d') }}</span>
        </h1>
        <a href="{{ route('training-sessions.index') }}" class="btn btn-outline-secondary">← Wróć do listy</a>
    </div>

    <div class="card mb-4 shadow-sm bg-light">
        <div class="card-body">
            <h5 class="card-title text-muted">Podsumowanie sesji</h5>
            <p class="card-text fs-5">
                Łączny przerzucony ciężar (Volume): <strong>{{ $trainingsession->getTotalVolume() }} kg</strong> 🏋️‍♂️
            </p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Wykonane ćwiczenia</h3>

        <a href="{{ route('training-exercises.create', ['training_session_id' => $trainingsession->id]) }}" class="btn btn-success">
            + Dodaj ćwiczenie
        </a>
    </div>

    @if($trainingsession->trainingExercises->count() > 0)
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Ćwiczenie</th>
                            <th>Powtórzenia</th>
                            <th>Ciężar (kg)</th>
                            <th class="text-end pe-4">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trainingsession->trainingExercises as $exercise)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $exercise->exerciseType->name }}</td>
                                <td>{{ $exercise->reps }}</td>
                                <td>{{ $exercise->weight ?? '-' }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('training-exercises.edit', $exercise->id) }}" class="btn btn-sm btn-outline-primary me-2">✏️ Edytuj</a>

                                    <form action="{{ route('training-exercises.destroy', $exercise->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Na pewno usunąć to ćwiczenie?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">🗑️ Usuń</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info shadow-sm">
            To była luźna sesja? Brak zapisanych ćwiczeń. Kliknij zielony przycisk, aby dodać pierwsze!
        </div>
    @endif

@endsection
