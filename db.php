<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "siyapatha";

// create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>