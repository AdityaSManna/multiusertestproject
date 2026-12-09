<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - {{ config('app.name', 'Laravel') }}</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-color: #f3f4f6;
      padding: 1rem;
    }

    .login-container {
      background: #ffffff;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      color: #111827;
      font-size: 1.5rem;
      margin-bottom: 0.25rem;
      text-align: center;
    }

    .subtitle {
      color: #6b7280;
      font-size: 0.875rem;
      text-align: center;
      margin-bottom: 1.75rem;
    }

    .alert-success {
      background-color: #dcfce7;
      color: #166534;
      padding: 0.75rem;
      border-radius: 8px;
      font-size: 0.875rem;
      margin-bottom: 1.25rem;
      text-align: center;
    }

    .input-group {
      margin-bottom: 1.25rem;
    }

    .input-group label {
      display: block;
      font-size: 0.875rem;
      font-weight: 500;
      color: #374151;
      margin-bottom: 0.5rem;
    }

    .input-group input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 0.95rem;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .input-group input:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .input-group input.is-invalid {
      border-color: #dc2626;
    }

    .error-text {
      display: block;
      color: #dc2626;
      font-size: 0.8rem;
      margin-top: 0.35rem;
    }

    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.85rem;
      margin-bottom: 1.5rem;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      color: #4b5563;
      cursor: pointer;
    }

    .forgot-link,
    .signup-text a {
      color: #2563eb;
      text-decoration: none;
      font-weight: 500;
    }

    .forgot-link:hover,
    .signup-text a:hover {
      text-decoration: underline;
    }

    .login-btn {
      width: 100%;
      padding: 0.75rem;
      background-color: #2563eb;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .login-btn:hover {
      background-color: #1d4ed8;
    }

    .signup-text {
      text-align: center;
      margin-top: 1.5rem;
      font-size: 0.875rem;
      color: #4b5563;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Welcome Back</h2>
    <p class="subtitle">Please enter your details to sign in.</p>

    {{-- Session Status (e.g., Password Reset Success Message) --}}
    @if (session('status'))
      <div class="alert-success">
        {{ session('status') }}
      </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
      @csrf

      <div class="input-group">
        <label for="email">Email</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          value="{{ old('email') }}" 
          placeholder="you@example.com" 
          class="@error('email') is-invalid @enderror"
          required 
          autofocus
        >
        @error('email')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <div class="input-group">
        <label for="password">Password</label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          placeholder="••••••••" 
          class="@error('password') is-invalid @enderror"
          required
        >
        @error('password')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-options">
        <label class="remember-me">
          <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember me
        </label>
        
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
        @endif
      </div>

      <button type="submit" class="login-btn">Sign In</button>
    </form>

    @if (Route::has('register'))
      <p class="signup-text">
        Don't have an account? <a href="{{ route('register') }}">Sign up</a>
      </p>
    @endif
  </div>
</body>
</html>
