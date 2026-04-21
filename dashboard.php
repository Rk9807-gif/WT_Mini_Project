<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Event Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: scale(1.02); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Event Hub</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Available Events</h2>
    <div class="row">
        <?php
        $user_id = $_SESSION['user_id'];

        // Query to hide events already joined
        $query = "SELECT * FROM events 
                  WHERE id NOT IN (SELECT event_id FROM registrations WHERE student_id = '$user_id')";

        $res = mysqli_query($conn, $query);

        if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_assoc($res)) {
                echo "
                <div class='col-md-4 mb-3'>
                    <div class='card p-3 shadow-sm h-100'>
                        <div class='card-body d-flex flex-column'>
                            <h5 class='card-title'>{$row['title']}</h5>
                            <p class='text-muted small'>{$row['venue']} | {$row['event_date']}</p>
                            <div class='mt-auto'>
                                <a href='book.php?id={$row['id']}' class='btn btn-primary btn-sm w-100'>Join Event</a>
                            </div>
                        </div>
                    </div>
                </div>";
            }
        } else {
            echo "<div class='col-12'><div class='alert alert-info'>No new events available for you right now!</div></div>";
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>