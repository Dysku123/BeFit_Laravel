@extends('layout')

@section('content')
    <div class="px-4 py-5 my-5 text-center">
        <h1 class="display-1 fw-bold">🏋️‍♂️ BeFit</h1>
        <div class="col-lg-6 mx-auto">
            <p class="lead mb-4">Twój osobisty asystent treningowy. Śledź postępy, analizuj wyniki i buduj formę życia.</p>

            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                @auth
                    <a href="{{ route('training-sessions.index') }}" class="btn btn-primary btn-lg px-4 gap-3">Wróć do treningów</a>
                    <a href="{{ route('stats.index') }}" class="btn btn-outline-secondary btn-lg px-4">Zobacz statystyki</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 gap-3">Zaloguj się</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-4">Załóż konto</a>
                @endauth
            </div>
        </div>
    </div>
@endsection
