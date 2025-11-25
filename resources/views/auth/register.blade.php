@extends('adminlte::auth.auth-page', ['auth_type' => 'register'])

@section('auth_header', 'Register a new account')

@section('auth_body')
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="input-group mb-3">
        <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
        <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
        </div>
    </div>
    <div class="input-group mb-3">
        <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
        <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
        </div>
    </div>
    <div class="input-group mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
        <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-envelope"></span></div>
        </div>
    </div>
    <div class="input-group mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Register</button>
    <p class="mt-3 mb-1">
        <a href="{{ route('login') }}" class="btn btn-default btn-block">I already have an account</a>
    </p>
</form>
@endsection
