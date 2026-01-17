@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title mb-4">Dodaj nowy typ ćwiczenia</h2>
                    <p class="text-muted">Wpisz nazwę ćwiczenia, które chcesz śledzić (np. Martwy ciąg, Bieganie).</p>

                    <form action="{{ route('exercise-types.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nazwa ćwiczenia:</label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="np. Wyciskanie na ławce" value="{{ old('name') }}" required autofocus>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Zapisz w bazie</button>
                            <a href="{{ url('/exercise-types') }}" class="btn btn-outline-secondary">Anuluj</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
