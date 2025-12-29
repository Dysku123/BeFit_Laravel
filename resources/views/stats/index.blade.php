@extends('layout')

@section('content')
    <div class="mb-4">
        <h1>📊 Statystyki Treningowe</h1>
        <p class="text-muted">Liczba wykonanych serii poszczególnych ćwiczeń w ciągu ostatnich 4 tygodni.</p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-striped">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Ćwiczenie</th>
                                <th class="text-center">Ilość serii (ostatnie 28 dni)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats as $stat)
                                <tr>
                                    <td>{{ $stat->name }}</td>
                                    <td class="text-center">
                                        @if($stat->training_exercises_count > 0)
                                            <span class="badge bg-success fs-6">{{ $stat->training_exercises_count }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">💡 Wskazówka</h5>
                    <p class="card-text small">Regularność to klucz! Staraj się utrzymać zbalansowaną liczbę serii dla wszystkich partii mięśniowych.</p>
                    <a href="{{ route('training-sessions.index') }}" class="btn btn-outline-primary w-100 mt-2">Wróć do treningów</a>
                </div>
            </div>
        </div>
    </div>
@endsection
