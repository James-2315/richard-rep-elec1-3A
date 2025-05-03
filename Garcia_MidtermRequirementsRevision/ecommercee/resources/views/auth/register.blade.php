<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #73A1B2;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .register-container {
      background-color: whitesmoke;
      color: #0D8ABC;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      display: flex;
      overflow: hidden;
      max-width: 900px;
      width: 100%;
    }
    .register-form {
      padding: 3rem;
      width: 50%;
    }
    .register-form h2 {
      font-weight: bold;
      margin-bottom: 1rem;
    }
    .form-check-label {
      margin-left: 0.5rem;
    }
    .register-image {
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      background-color: white;
      width: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .register-image img {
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
      .register-container {
        flex-direction: column;
      }
      .register-form, .register-image {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="register-container">
    <div class="register-form">
      <h2>Sign Up</h2>
      <p class="text-muted">Create your account below.</p>
      <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
        </div>
        <button type="submit" class="btn w-100" style="background-color: #146ca4; color:white">Sign Up</button>
        <div class="text-center mt-3">
          <span class="form-text">Already have an account? <a href="{{ url('/login') }}">Login</a></span>
        </div>
      </form>
    </div>
    <div class="register-image">
      <img src="{{ asset(path: 'images/login.jpg') }}" alt="register illustration" />
    </div>
  </div>
</body>
</html>
