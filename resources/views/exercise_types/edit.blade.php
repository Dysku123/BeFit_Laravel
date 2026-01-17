@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title mb-4">Edytuj nazwę ćwiczenia</h2>

                    <form action="{{ url('/exercise-types/'.$exerciseType->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nazwa ćwiczenia:</label>
                            <input type="text" class="form-control" name="name" id="name" value="{{ $exerciseType->name }}" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Zaktualizuj nazwę</button>
                            <a href="{{ url('/exercise-types') }}" class="btn btn-outline-secondary">Anuluj</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
