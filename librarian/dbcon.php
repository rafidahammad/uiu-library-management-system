<?php
$conn = mysqli_connect("localhost", "root", "", "jnv");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
