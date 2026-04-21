<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campus Event Hub | Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            height: 100vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container">
            <h1 class="display-3 fw-bold">Campus Event Hub</h1>
            <p class="lead mb-4">Discover, Join, and Manage University Events in one place.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="login.php" class="btn btn-primary btn-lg px-4 gap-3">Student Login</a>
                <a href="signup.php" class="btn btn-outline-light btn-lg px-4">Create Account</a>
            </div>
            <div class="mt-5">
                <a href="login.php?type=admin" class="text-white-50 text-decoration-none">Are you an Administrator? Click here</a>
            </div>
        </div>
    </div>
</body>
</html>