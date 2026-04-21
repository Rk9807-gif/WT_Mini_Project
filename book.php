<?php
// 1. Start the session and connect to DB
include 'db.php'; 

// 2. Check if the session pass is actually there
if(!isset($_SESSION['user_id'])) {
    // If no pass, THEN we go to login
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$event_id = $_GET['id'];

// 3. Perform the join
$sql = "INSERT INTO registrations (student_id, event_id) VALUES ('$user_id', '$event_id')";

if(mysqli_query($conn, $sql)) {
    // 4. Alert the user and send them to the DASHBOARD, not the landing page
    echo "<script>
            alert('Event Joined Successfully!');
            window.location.href='dashboard.php'; 
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>