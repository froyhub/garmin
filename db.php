<?php

$host = "127.0.0.1:3307";
$db_user = "root";
$db_pass = "root";
$db_name = "event_system";

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>