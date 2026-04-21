<?php 
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }

$event_id = $_GET['id'];
$event_res = mysqli_query($conn, "SELECT title FROM events WHERE id = $event_id");
$event = mysqli_fetch_assoc($event_res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Participants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h3>Attendees: <span class="text-primary"><?php echo $event['title']; ?></span></h3>
    <hr>
    <table class="table table-striped mt-4">
        <thead class="table-light"><tr><th>Name</th><th>Email</th></tr></thead>
        <tbody>
            <?php
            $q = "SELECT u.name, u.email FROM users u JOIN registrations r ON u.id = r.student_id WHERE r.event_id = $event_id";
            $res = mysqli_query($conn, $q);
            if(mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){ echo "<tr><td>{$row['name']}</td><td>{$row['email']}</td></tr>"; }
            } else { echo "<tr><td colspan='2' class='text-center'>No participants yet.</td></tr>"; }
            ?>
        </tbody>
    </table>
    <a href="admin.php" class="btn btn-secondary mt-3">Back to Admin Panel</a>
</body>
</html>