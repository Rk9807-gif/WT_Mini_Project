<?php
$user_id = $_SESSION['user_id'];

// This query selects events that do NOT have a matching registration for this user
$query = "SELECT * FROM events 
          WHERE id NOT IN (SELECT event_id FROM registrations WHERE student_id = '$user_id')";

$res = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($res)) {
    echo "
    <div class='col-md-4 mb-3'>
        <div class='card p-3 shadow-sm'>
            <h5>{$row['title']}</h5>
            <p>{$row['venue']} | {$row['event_date']}</p>
            <a href='book.php?id={$row['id']}' class='btn btn-primary btn-sm'>Join Event</a>
        </div>
    </div>";
}
?>