<?php
include 'db.php';

// 1. Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$event_id = $_GET['id'];

// 2. Insert into registrations table
$sql = "INSERT INTO registrations (student_id, event_id) VALUES ('$user_id', '$event_id')";

if(mysqli_query($conn, $sql)) {
    // 3. The JavaScript Alert
    echo "<script>
            alert('Registration Successful!');
            window.location.href='index.php';
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>