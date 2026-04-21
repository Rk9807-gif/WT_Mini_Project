<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="container py-5">
    <h3>Admin: Add Event</h3>
    <form method="POST" class="border p-3 w-50">
        <input type="text" name="title" class="form-control mb-2" placeholder="Event Title" required>
        <input type="text" name="venue" class="form-control mb-2" placeholder="Venue" required>
        <input type="date" name="edate" class="form-control mb-2" required>
        <button name="add" class="btn btn-dark">Add Event</button>
    </form>
    <?php
    if(isset($_POST['add'])){
        $t = $_POST['title']; $v = $_POST['venue']; $d = $_POST['edate'];
        mysqli_query($conn, "INSERT INTO events (title, venue, event_date) VALUES ('$t', '$v', '$d')");
        echo "Event Added!";
    }
    ?>
    <br><a href="index.php">Go to Dashboard</a>
</body>
</html>