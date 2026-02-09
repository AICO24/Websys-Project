<?php
// database connection
$db = mysqli_connect('localhost', 'root', '', 'gochaico');

if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

