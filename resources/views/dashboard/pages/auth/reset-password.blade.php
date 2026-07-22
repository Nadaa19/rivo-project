@extends('dashboard.layout.guest')

@section('content')

<form action="{{ route('password.update') }}" method="POST">
    @csrf

    <input
        type="hidden"
        name="token"
        value="{{ $token }}"
    >

    <input
        type="hidden"
        name="email"
        value="{{ request('email') }}"
    >

    <h2>Reset Password</h2>

    <p class="subtitle">
        Enter your new password.
    </p>

    <div class="rivo-form-group">

        <label>New Password</label>

        <div class="rivo-input-wrap">
            <i class="bi bi-lock"></i>

            <input
                type="password"
                name="password"
                class="form-control"
                required
            >
        </div>

    </div>

    <div class="rivo-form-group">

        <label>Confirm Password</label>

        <div class="rivo-input-wrap">
            <i class="bi bi-lock"></i>

            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                required
            >
        </div>

    </div>

    <button
        class="btn btn-rivo-primary w-100"
    >
        Reset Password
    </button>

</form>

@endsection
