<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Szczegóły treningu</title>
</head>
<body>

    <h1>Trening z dnia: {{ $trainingsession->date }}</h1>
    <a href="{{ route('training-sessions.index') }}">← Wróć do listy</a>

    <hr>

    <div>
        <h3>Statystyki treningu:</h3>
        <p>Łączny przerzucony ciężar (Volume): <strong>{{ $trainingsession->getTotalVolume() }} kg</strong></p>
    </div>

    <hr>

    <h3>Wykonane ćwiczenia:</h3>

    @if($trainingsession->trainingExercises->count() > 0)
        <table border="1">
            <thead>
                <tr>
                    <th>Ćwiczenie</th>
                    <th>Powtórzenia</th>
                    <th>Ciężar (kg)</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                @foreach($trainingsession->trainingExercises as $exercise)
                    <tr>
                        <td>{{ $exercise->exerciseType->name }}</td>
                        <td>{{ $exercise->reps }}</td>
                        <td>{{ $exercise->weight ?? '-' }}</td>

                        <td>
                            <a href="{{ route('training-exercises.edit', $exercise->id) }}" style="margin-right: 10px; text-decoration: none;">✏️ Edytuj</a>

                            <form action="{{ route('training-exercises.destroy', $exercise->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Na pewno chcesz usunąć to ćwiczenie?')">Usuń</button>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Brak ćwiczeń w tej sesji.</p>
    @endif

    <hr>

    <h3>Dodaj ćwiczenie:</h3>

    <form action="{{ route('training-sessions.exercises.store', $trainingsession->id) }}" method="POST">
        @csrf

        <label>Wybierz ćwiczenie:</label>
        <select name="exercise_type_id" required>
            @foreach($exerciseTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
        </select>

        <br><br>

        <label>Powtórzenia:</label>
        <input type="number" name="reps" required placeholder="np. 12">

        <br><br>

        <label>Ciężar (opcjonalnie):</label>
        <input type="number" step="0.5" name="weight" placeholder="np. 20.5">

        <br><br>

        <button type="submit">Dodaj do treningu</button>
    </form>

</body>
</html>
