<?php
include "connectdb.php";

$user = null;

if (isset($_COOKIE['user_id'])) {
    $query = "SELECT * FROM users WHERE user_id = {$_COOKIE['user_id']}";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_array($result);
    }
}
?>