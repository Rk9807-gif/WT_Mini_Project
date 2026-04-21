<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Event Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
    <div class="card shadow mx-auto" style="width: 400px; border-radius: 15px;">
        <div class="card-body p-5">
            <?php 
                // Detect if admin login is requested via URL
                $isAdmin = (isset($_GET['type']) && $_GET['type'] == 'admin'); 
            ?>
            
            <h3 class="text-center mb-4"><?php echo $isAdmin ? 'Admin Login' : 'Student Login'; ?></h3>
            
            <form method="POST" action="login_process.php">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="login" class="btn <?php echo $isAdmin ? 'btn-dark' : 'btn-primary'; ?> w-100 py-2">
                    Login as <?php echo $isAdmin ? 'Admin' : 'Student'; ?>
                </button>
            </form>

            <hr class="my-4">
            
            <div class="text-center">
                <?php if($isAdmin): ?>
                    <a href="login.php" class="small text-decoration-none text-muted">Not an Admin? Student Login</a>
                <?php else: ?>
                    <a href="signup.php" class="small text-decoration-none">Don't have an account? Sign up</a><br>
                    <a href="login.php?type=admin" class="small text-danger text-decoration-none mt-2 d-inline-block">Switch to Admin Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>