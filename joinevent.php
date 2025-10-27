<?php
include "connectdb.php";

$user_id = $_COOKIE['user_id'] ?? 0;

$event_id = $_POST['event_id'] ?? 0;

if ($user_id <= 0 || $event_id <= 0) {
    die("Invalid user or event ID");
}

$check = $conn->query("SELECT id FROM event_user WHERE user_id = $user_id AND event_id = $event_id");
if ($check->num_rows > 0) {
    die("You've already joined this event");
}

$result = $conn->query("INSERT INTO event_user (user_id, event_id) VALUES ($user_id, $event_id)");

if ($result) {
    echo "You've successfully joined the event!";
} else {
    echo "Error joining event: " . $conn->error;
}

$conn->close();
?>