<?php include 'db.php'; 
if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['pass']; 

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Account Created!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="bg-light d-flex align-items-center vh-100">
    <form method="POST" class="card p-4 mx-auto shadow" style="width: 350px;">
        <h4 class="text-center">Signup</h4>
        <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="pass" class="form-control mb-3" placeholder="Password" required>
        <button name="register" class="btn btn-primary w-100">Register</button>
        <a href="login.php" class="mt-2 text-center d-block">Login here</a>
    </form>
</body>
</html>