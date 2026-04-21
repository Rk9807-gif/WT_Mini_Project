<?php
include 'db.php';

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    
    if($user = mysqli_fetch_assoc($res)){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        
        if($_SESSION['role'] == 'admin'){
            header("Location: admin.php");
        } else {
            // Updated to point to your new dashboard filename
            header("Location: dashboard.php"); 
        }
        exit();
    } else {
        echo "<script>alert('Invalid Credentials'); window.location='login.php';</script>";
    }
}
?>