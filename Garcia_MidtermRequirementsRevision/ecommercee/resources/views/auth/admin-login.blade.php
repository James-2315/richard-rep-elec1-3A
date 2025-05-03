<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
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
    .form-control {
      border-radius: 0.5rem;
      padding: 0.5rem 0.75rem;
      font-size: 0.9rem;
    }
    .form-control:focus {
      border-color: #0D8ABC;
      box-shadow: 0 0 0 0.25rem rgba(13, 138, 188, 0.25);
    }
    .btn-primary {
      background-color: #0D8ABC;
      border-color: #0D8ABC;
      padding: 0.75rem;
      font-size: 1rem;
      border-radius: 0.75rem;
    }
    .btn-primary:hover {
      background-color: #146ca4;
      border-color: #146ca4;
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
      <h2>Admin Login</h2>
      <p class="text-muted">Please enter your admin credentials to log in.</p>
      
      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <form action="{{ route('admin.login') }}" method="POST">
        @csrf
        <div class="mb-3">
          <input type="email" name="email" id="email" class="form-control" placeholder="admin@example.com" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check d-flex align-items-center mb-0">
            <input class="form-check-input mt-0" type="checkbox" id="rememberMe">
            <label class="form-check-label small ms-1 mb-0" for="rememberMe">Remember me</label>
          </div>
          <a href="{{ url('/forgot-password') }}" class="form-text text-decoration-none small mb-0">Forgot Password?</a>
        </div>
        <button type="submit" class="btn w-100" style="background-color: #146ca4; color:white">Log In</button>
      </form>
    </div>
    <div class="login-image">
      <img src="{{ asset(path: 'images/adminlalaki.jpg') }}" alt="login illustration" />
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
