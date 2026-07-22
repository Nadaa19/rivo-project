<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Rivo Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('rivo-assets') }}/css/style.css" rel="stylesheet">
</head>
<body>
  <div id="rivoLoader" class="rivo-loader">
    <div class="rivo-loader__spinner"></div>
    <span class="rivo-loader__text">Loading Rivo...</span>
  </div>

  <div class="rivo-login-page">
    <!-- Branding Section -->
    <section class="rivo-login-brand">
      <div class="rivo-login-brand__shape"></div>
      <div class="rivo-login-brand__shape"></div>
      <div class="rivo-login-brand__shape"></div>
      <div class="rivo-login-brand__content">
        <div class="rivo-login-brand__logo">R</div>
        <h1>Rivo</h1>
        <p>Premium admin dashboard for modern businesses. Manage users, products, orders and more in one place.</p>
      </div>
    </section>

    <!-- Login Form -->
    <section class="rivo-login-form-wrap">
        @yield('content')
    </section>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('rivo-assets' ).'/js/script.js' }}"></script>
</body>
</html>
