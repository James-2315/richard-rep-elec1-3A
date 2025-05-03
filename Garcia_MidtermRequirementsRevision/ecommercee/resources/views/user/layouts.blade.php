<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { margin: 0; padding: 0; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; background-color: #0D8ABC; padding: 20px; color: white; }
        .user-info { text-align: center; margin-bottom: 40px; }
        .user-avatar img { width: 100px; height: 100px; object-fit: cover; border-radius: 50%; margin-bottom: 10px; }
        .user-info h5 { margin: 0; font-size: 18px; }
        .user-info p { margin: 0; font-size: 14px; color: #e0e0e0; }
        .nav-links { display: flex; flex-direction: column; gap: 10px; }
        .nav-links a { color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; text-align: left; }
        .nav-links a:hover { background-color: #146ca4; }
        .main-content { margin-left: 250px; padding: 30px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="user-info">
            <div class="user-avatar">
                <a href="{{ route('user.profile') }}">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(session('user_name')) }}&background=46648c&color=fff&size=256" alt="User Avatar">
                </a>
            </div>
            <h5>{{ session('user_name') }}</h5>
            <p>{{ session('user_email') }}</p>
            <hr>
        </div>
        <div class="nav-links">
            <a href="{{ route('user.homepage') }}"><i class="bi bi-house-door"></i> Home</a>
            <a href="{{ route('user.cart.view') }}"><i class="bi bi-cart"></i> My Cart</a>
            <a href="{{ route('user.orders') }}"><i class="bi bi-box-seam"></i> My Orders</a>
            <a href="{{ route('user.profile') }}"><i class="bi bi-person"></i> Profile</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
        <form id="logout-form" action="{{ route('user.logout') }}" method="POST" style="display: none;">@csrf</form>
    </div>
    <div class="main-content">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
