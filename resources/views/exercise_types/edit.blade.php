<h1>Edytuj ćwiczenie</h1>

<form action="{{ route('exercise-types.update', $exerciseType->id) }}" method="POST">
    @csrf

    @method('PUT')

    <label>Nazwa ćwiczenia:</label>
    <input type="text" name="name" value="{{ $exerciseType->name }}" required>

    <button type="submit">Zapisz zmiany</button>
</form>
