<?php
$con = mysqli_connect('localhost', 'root', '', '034');
if (mysqli_connect_errno()) {
    die("Connection Error: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8mb4");
?>