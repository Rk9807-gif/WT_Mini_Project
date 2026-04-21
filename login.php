<?php include 'db.php'; 
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['pass'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    if($user = mysqli_fetch_assoc($res)){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: index.php");
    } else { echo "<p class='text-danger text-center'>Login Failed</p>"; }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="bg-light d-flex align-items-center vh-100">
    <form method="POST" class="card p-4 mx-auto shadow" style="width: 350px;">
        <h4 class="text-center">Login</h4>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="pass" class="form-control mb-3" placeholder="Password" required>
        <button name="login" class="btn btn-success w-100">Login</button>
    </form>
</body>
</html>