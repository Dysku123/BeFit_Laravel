@extends('layout')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4>Logowanie do BeFit</h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Adres Email</label>
                        <input type="email" name="email" class="form-control" id="email" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Hasło</label>
                        <input type="password" name="password" class="form-control" id="password" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Zaloguj się</button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('register') }}" class="text-decoration-none">Nie masz konta? Zarejestruj się</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
