<h1>Dodaj nową sesję treningową</h1>

<form action="{{ route('training-sessions.store') }}" method="POST">
    @csrf

    <label>Data treningu:</label>
    <input type="date" name="date" required>

    <button type="submit">Utwórz sesję</button>
</form>
