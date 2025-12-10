<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Member Login</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
</head>
<body>
  <main class="login-card" role="main" aria-labelledby="loginTitle">
    <div class="brand" aria-hidden="false">
      <img src="{{ asset('images/crochetbyrealogo.png') }}" class="logo" alt="Logo">
      <h1 id="loginTitle">Member Login</h1>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
      @csrf
      <div class="field">
        <label for="email">Email</label>
        <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="you@email.com"
        required autocomplete="email" inputmode="email" autofocus>
        @error('email') <div class="error" role="alert">{{ $message }}</div> @enderror
      </div>
      <div class="field">
        <label for="password">Password</label>
        <div class="row" style="align-items:center;">
          <input id="password" class="input" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
          <button type="button" class="action-btn" id="togglePassword" aria-pressed="false" aria-label="Show password">Show</button>
        </div>
        @error('password') <div class="error" role="alert">{{ $message }}</div> @enderror
      </div>
      <div class="controls" style="margin-top:8px;">
        <div class="left">
          <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <span>Remember me</span>
          </label>
        </div>

        <div class="links">
          
          <a href="{{ route('register') }}">Don’t have an account?</a>
        </div>
      </div>

      @if(session('error'))
        <div class="error" role="alert" style="margin-top:12px;">{{ session('error') }}</div>
      @endif

      <div style="margin-top:18px;">
        <button type="submit" id="submitBtn" class="submit">Login</button>
      </div>
    </form>
  </main>
<script src="{{ asset('js/auth/login.js') }}"></script>
</body>
</html>
