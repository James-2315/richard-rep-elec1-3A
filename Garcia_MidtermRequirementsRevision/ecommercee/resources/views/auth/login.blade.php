<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #73A1B2;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-container {
      background-color: whitesmoke;
      color: #0D8ABC;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      display: flex;
      overflow: hidden;
      max-width: 900px;
      width: 100%;
    }
    .login-form {
      padding: 3rem;
      width: 50%;
    }
    .login-form h2 {
      font-weight: bold;
      margin-bottom: 1rem;
    }
    .form-check-label {
      margin-left: 0.5rem;
    }
    .login-image {
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      background-color: white;
      width: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-image img {
      width: 80%;
      height: auto;
    }
    .form-text a {
      text-decoration: none;
      color: #6c757d;
    }
    .form-text a:hover {
      text-decoration: underline;
    }
    @media (max-width: 768px) {
      .login-container {
        flex-direction: column;
      }
      .login-form, .login-image {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-form">
      <h2>Log in</h2>
      <p class="text-muted">Please enter your email and password.</p>

      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif
      
      <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email address" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check d-flex align-items-center mb-0">
            <input class="form-check-input mt-0" type="checkbox" id="rememberMe">
            <label class="form-check-label small ms-1 mb-0" for="rememberMe">Remember me</label>
          </div>
          <a href="{{ url('/forgot-password') }}" class="form-text text-decoration-none small mb-0">Forgot Password?</a>
        </div>
        <button type="submit" class="btn w-100" style="background-color: #146ca4; color:white">Log In</button>
        <div class="text-center mt-3">
          <span class="form-text">Don't have an account? <a href="{{ url('/register') }}">Sign up</a></span>
        </div>
      </form>
    </div>
    <div class="login-image">
      <img src="{{ asset(path: 'images/bglogin.jpg') }}" alt="login illustration" />
    </div>
  </div>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>
