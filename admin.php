<?php 
include 'db.php'; 

// SECURE THE BACKEND: Redirect if the user is not an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <div class="card p-4 shadow-sm mb-5 border-0">
        <h5 class="mb-3">Add New Event</h5>
        <form method="POST" class="row g-3">
            <div class="col-md-5"><input type="text" name="title" class="form-control" placeholder="Event Name" required></div>
            <div class="col-md-3"><input type="text" name="venue" class="form-control" placeholder="Venue" required></div>
            <div class="col-md-2"><input type="date" name="edate" class="form-control" required></div>
            <div class="col-md-2"><button name="add" class="btn btn-primary w-100">Add</button></div>
        </form>
    </div>

    <?php
    if(isset($_POST['add'])){
        $t = $_POST['title']; $v = $_POST['venue']; $d = $_POST['edate'];
        mysqli_query($conn, "INSERT INTO events (title, venue, event_date) VALUES ('$t', '$v', '$d')");
        echo "<meta http-equiv='refresh' content='0'>"; // Refresh to update lists
    }
    ?>

    <h4 class="mb-3">Upcoming Events</h4>
    <div class="table-responsive bg-white shadow-sm rounded mb-5">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr><th>Event</th><th>Venue</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php
                $q = "SELECT e.*, (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) as total FROM events e WHERE event_date >= '$today' ORDER BY event_date ASC";
                $res = mysqli_query($conn, $q);
                while($row = mysqli_fetch_assoc($res)){
                    echo "<tr>
                        <td><strong>{$row['title']}</strong></td>
                        <td>{$row['venue']}</td>
                        <td>{$row['event_date']}</td>
                        <td>
                            <a href='participants.php?id={$row['id']}' class='btn btn-sm btn-info text-white'>
                                View Participants ({$row['total']})
                            </a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h4 class="text-muted mb-3">Event History</h4>
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-sm text-muted mb-0">
            <tbody>
                <?php
                $res_past = mysqli_query($conn, "SELECT * FROM events WHERE event_date < '$today' ORDER BY event_date DESC");
                while($row = mysqli_fetch_assoc($res_past)){
                    echo "<tr>
                        <td>{$row['title']}</td>
                        <td>{$row['venue']}</td>
                        <td>{$row['event_date']}</td>
                        <td><span class='badge bg-secondary'>Completed</span></td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>