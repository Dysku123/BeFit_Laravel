<h1>Edytuj sesję treningową</h1>

<form action="{{ route('training-sessions.update', $trainingsession->id) }}" method="POST">
    @csrf

    @method('PUT')

    <label>Data treningu:</label>
    <input type="date" name="date" value="{{ date('Y-m-d', strtotime($trainingsession->date)) }}" required>
    <button type="submit">Zapisz zmiany</button>
</form>
