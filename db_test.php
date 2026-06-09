<?php
// Test database connection
$conn = mysqli_connect("localhost", "root", "", "mj_luxe_events");

if ($conn) {
    echo "Database connected successfully!";
} else {
    echo "Connection failed: " . mysqli_connect_error();
}
?>