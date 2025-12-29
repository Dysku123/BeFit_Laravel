<h1>Dodaj nowe ćwiczenie</h1>

<form action="{{ route('exercise-types.store') }}" method="POST">
    @csrf
    <label>Nazwa ćwiczenia:</label>
    <input type="text" name="name" required>

    <button type="submit">Zapisz</button>
</form>
