@extends('dashboard.layout.guest')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<form action="{{ route('login.check') }}" method="POST">
    @csrf

    <h2>Welcome back</h2>
    <p class="subtitle">Sign in to your admin account to continue</p>

    <div class="rivo-form-group">
        <label>Email Address</label>

        <div class="rivo-input-wrap">
            <i class="bi bi-envelope"></i>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="admin@rivo.com"
                required
            >
        </div>
    </div>

    <div class="rivo-form-group">
        <label>Password</label>

        <div class="rivo-input-wrap">
            <i class="bi bi-lock"></i>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
            >
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                name="remember"
                id="remember"
            >

            <label class="form-check-label" for="remember">
                Remember me
            </label>
        </div>

        <a href="{{ route('password.request') }}">
            Forgot password?
        </a>
    </div>

    <button
        type="submit"
        class="btn btn-rivo-primary w-100 py-2 mb-3"
    >
        <i class="bi bi-box-arrow-in-right me-2"></i>

        Sign In
    </button>

</form>

@endsection
