@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title mb-4">Edytuj datę treningu</h2>

                    <form action="{{ route('training-sessions.update', $trainingSession->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="date" class="form-label">Data treningu:</label>
                            <input type="date" class="form-control" name="date" id="date" value="{{ $trainingSession->date }}" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning text-dark">Zapisz zmiany</button>
                            <a href="{{ route('training-sessions.index') }}" class="btn btn-outline-secondary">Anuluj</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
