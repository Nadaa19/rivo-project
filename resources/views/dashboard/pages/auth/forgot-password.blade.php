@extends('dashboard.layout.guest')

@section('content')

<form action="{{ route('password.email') }}" method="POST">
    @csrf

    <h2>Forgot Password</h2>

    <p class="subtitle">
        Enter your email address and we'll send you a password reset link.
    </p>

    <div class="rivo-form-group">
        <label>Email Address</label>

        <div class="rivo-input-wrap">
            <i class="bi bi-envelope"></i>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email"
                required
            >
        </div>
    </div>

    <button
        type="submit"
        class="btn btn-rivo-primary w-100 py-2"
    >
        Send Reset Link
    </button>

    <div class="text-center mt-3">
        <a href="{{ route('login.form') }}">
            Back to Login
        </a>
    </div>

</form>

@endsection
