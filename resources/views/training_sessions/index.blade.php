@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📅 Moje sesje treningowe</h1>
        <a href="{{ route('training-sessions.create') }}" class="btn btn-success">+ Nowy trening</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($trainingSessions->count() > 0)
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Data treningu</th>
                            <th>Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trainingSessions as $session)
                            <tr>
                                <td>
                                    <strong>{{ $session->date }}</strong>
                                </td>
                                <td>
                                    <a href="{{ route('training-sessions.show', $session->id) }}" class="btn btn-sm btn-info text-white me-2">👁️ Szczegóły</a>
                                    <a href="{{ route('training-sessions.edit', $session->id) }}" class="btn btn-sm btn-warning me-2">✏️ Edytuj</a>

                                    <form action="{{ route('training-sessions.destroy', $session->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Czy na pewno chcesz usunąć ten trening?')">🗑️ Usuń</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">Nie masz jeszcze żadnych treningów.</p>
                    <a href="{{ route('training-sessions.create') }}" class="btn btn-primary">Dodaj pierwszy trening</a>
                </div>
            @endif
        </div>
    </div>
@endsection
