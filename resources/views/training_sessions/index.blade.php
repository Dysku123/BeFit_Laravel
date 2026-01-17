@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📅 Moje sesje treningowe</h1>
        <a href="{{ route('training-sessions.create') }}" class="btn btn-success">
            + Nowy trening
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($trainingSessions->count() > 0)
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Data treningu</th>
                            <th class="text-end">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trainingSessions as $session)
                            <tr>
                                <td>
                                    <span class="fs-5 fw-bold">
                                        {{ \Carbon\Carbon::parse($session->date)->format('Y-m-d') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('training-sessions.show', $session->id) }}" class="btn btn-sm btn-outline-primary">
                                            👁️ Szczegóły
                                        </a>
                                        <a href="{{ route('training-sessions.edit', $session->id) }}" class="btn btn-sm btn-outline-warning">
                                            ✏️ Edytuj
                                        </a>

                                        <form action="{{ route('training-sessions.destroy', $session->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Czy na pewno chcesz usunąć ten trening?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                🗑️ Usuń
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-5">
                    <h4 class="text-muted mb-3">Nie masz jeszcze żadnych treningów.</h4>
                    <a href="{{ route('training-sessions.create') }}" class="btn btn-primary btn-lg">Dodaj pierwszy trening</a>
                </div>
            @endif
        </div>
    </div>
@endsection
