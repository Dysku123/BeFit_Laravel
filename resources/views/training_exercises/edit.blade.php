<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edytuj ćwiczenie</title>
</head>
<body>

    <h1>Edycja ćwiczenia</h1>
    <a href="{{ route('training-sessions.show', $exercise->training_session_id) }}">← Anuluj i wróć</a>

    <hr>

    <form action="{{ route('training-exercises.update', $exercise->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Ćwiczenie:</label>
        <select name="exercise_type_id" required>
            @foreach($exerciseTypes as $type)
                <option value="{{ $type->id }}"
                    {{ $exercise->exercise_type_id == $type->id ? 'selected' : '' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Powtórzenia:</label>
        <input type="number" name="reps" required value="{{ $exercise->reps }}">

        <br><br>

        <label>Ciężar (opcjonalnie):</label>
        <input type="number" step="0.5" name="weight" value="{{ $exercise->weight }}">

        <br><br>

        <button type="submit">Zapisz zmiany</button>
    </form>

</body>
</html>
