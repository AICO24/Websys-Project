<?php
// database connection
// updated for InfinityFree hosting
$db = mysqli_connect('sql106.infinityfree.com', 'if0_41283508', 'NPGc7csCmpGMP', 'if0_41283508_gochaico');

if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}   
?>

