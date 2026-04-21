<?php
$conn = mysqli_connect("localhost", "root", "", "campus_event_db", "3307");

if (!$conn) {
    // If 3307 fails, try 3306
    $conn = mysqli_connect("localhost", "root", "", "campus_event_db", "3306");
}

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();
?>