@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Dostępne typy ćwiczeń</h1>
        <a href="{{ url('/exercise-types/create') }}" class="btn btn-success">+ Dodaj nowe ćwiczenie</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nazwa ćwiczenia</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($exerciseTypes as $type)
                        <tr>
                            <td>{{ $type->name }}</td>
                            <td>
                                <a href="{{ url('/exercise-types/'.$type->id.'/edit') }}" class="btn btn-sm btn-outline-primary me-2">Edytuj</a>

                                <form action="{{ url('/exercise-types/'.$type->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Usunąć?')">Usuń</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
